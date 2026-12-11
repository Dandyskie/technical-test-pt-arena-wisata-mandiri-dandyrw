<?php
/**
 * Custom post type Pelatihan, taxonomy Jenis, dan meta box.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_register_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'        => array(
				'name'          => 'Pelatihan',
				'singular_name' => 'Pelatihan',
				'add_new_item'  => 'Tambah Pelatihan',
				'edit_item'     => 'Edit Pelatihan',
				'all_items'     => 'Semua Pelatihan',
			),
			'public'        => true,
			'has_archive'   => 'pelatihan',
			'rewrite'       => array( 'slug' => 'pelatihan' ),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'jenis_pelatihan',
		'pelatihan',
		array(
			'labels'       => array(
				'name'          => 'Jenis Pelatihan',
				'singular_name' => 'Jenis Pelatihan',
			),
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'jenis-pelatihan' ),
			'show_in_rest' => true,
		)
	);

	// Pendaftaran masuk ke dashboard (tidak tampil di publik).
	register_post_type(
		'pendaftaran',
		array(
			'labels'          => array(
				'name'          => 'Pendaftaran',
				'singular_name' => 'Pendaftaran',
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-clipboard',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fc_register_types' );

function fc_ensure_terms() {
	foreach ( array( 'Sertifikasi', 'Non Sertifikasi' ) as $name ) {
		if ( ! term_exists( $name, 'jenis_pelatihan' ) ) {
			wp_insert_term( $name, 'jenis_pelatihan' );
		}
	}
}
add_action( 'init', 'fc_ensure_terms', 20 );

/* ---------- Meta box ---------- */

function fc_meta_fields() {
	return array(
		'fc_mode'        => array( 'Mode (Online / Offline)', 'text' ),
		'fc_tanggal'     => array( 'Tanggal pelaksanaan (teks, mis. 12 Januari 2027)', 'text' ),
		'fc_lokasi'      => array( 'Lokasi / Kota', 'text' ),
		'fc_durasi'      => array( 'Durasi (mis. 3 hari)', 'text' ),
		'fc_modul'       => array( 'Modul yang dipelajari (satu baris satu item)', 'textarea' ),
		'fc_persyaratan' => array( 'Persyaratan peserta (satu baris satu item)', 'textarea' ),
		'fc_fasilitas'   => array( 'Fasilitas (satu baris satu item)', 'textarea' ),
		'fc_metode'      => array( 'Training method (satu baris satu item)', 'textarea' ),
		'fc_jadwal'      => array( 'Jadwal tersedia (format: Tanggal | Lokasi | Kuota, satu baris satu jadwal)', 'textarea' ),
	);
}

function fc_add_meta_box() {
	add_meta_box( 'fc_detail', 'Detail Pelatihan', 'fc_render_meta_box', 'pelatihan', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_add_meta_box' );

function fc_render_meta_box( $post ) {
	wp_nonce_field( 'fc_save_meta', 'fc_meta_nonce' );
	echo '<table class="form-table">';
	foreach ( fc_meta_fields() as $key => $def ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $def[0] ) . '</label></th><td>';
		if ( 'textarea' === $def[1] ) {
			echo '<textarea class="widefat" rows="5" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

function fc_save_meta( $post_id ) {
	if ( ! isset( $_POST['fc_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_meta_nonce'] ) ), 'fc_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( fc_meta_fields() as $key => $def ) {
		if ( isset( $_POST[ $key ] ) ) {
			$value = wp_unslash( $_POST[ $key ] );
			$value = ( 'textarea' === $def[1] ) ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_meta' );

/* ---------- Helper ---------- */

function fc_lines( $post_id, $key ) {
	$raw = (string) get_post_meta( $post_id, $key, true );
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) ) );
}

/**
 * Query pelatihan berdasarkan jenis, mengikuti filter di URL.
 */
function fc_training_query( $jenis_slug, $page_param ) {
	$paged = isset( $_GET[ $page_param ] ) ? max( 1, absint( $_GET[ $page_param ] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$args  = array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 6,
		'paged'          => $paged,
		'tax_query'      => array(
			array(
				'taxonomy' => 'jenis_pelatihan',
				'field'    => 'slug',
				'terms'    => $jenis_slug,
			),
		),
	);

	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['q'] ) ) {
		$args['s'] = sanitize_text_field( wp_unslash( $_GET['q'] ) );
	}
	$meta = array();
	if ( ! empty( $_GET['mode'] ) ) {
		$meta[] = array( 'key' => 'fc_mode', 'value' => sanitize_text_field( wp_unslash( $_GET['mode'] ) ) );
	}
	if ( ! empty( $_GET['kota'] ) ) {
		$meta[] = array( 'key' => 'fc_lokasi', 'value' => sanitize_text_field( wp_unslash( $_GET['kota'] ) ) );
	}
	if ( ! empty( $_GET['jenis'] ) && sanitize_title( wp_unslash( $_GET['jenis'] ) ) !== $jenis_slug ) {
		$args['post__in'] = array( 0 ); // Filter jenis lain -> kosongkan blok ini.
	}
	$urut = isset( $_GET['urut'] ) ? sanitize_key( wp_unslash( $_GET['urut'] ) ) : '';
	if ( 'az' === $urut || 'za' === $urut ) {
		$args['orderby'] = 'title';
		$args['order']   = 'az' === $urut ? 'ASC' : 'DESC';
	}
	// phpcs:enable
	if ( $meta ) {
		$args['meta_query'] = $meta;
	}

	return new WP_Query( $args );
}

function fc_pagination( $query, $page_param ) {
	if ( $query->max_num_pages < 2 ) {
		return;
	}
	$current = isset( $_GET[ $page_param ] ) ? max( 1, absint( $_GET[ $page_param ] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$base    = add_query_arg( $page_param, '%#%', get_post_type_archive_link( 'pelatihan' ) );
	$links   = paginate_links(
		array(
			'base'      => $base,
			'format'    => '',
			'current'   => $current,
			'total'     => $query->max_num_pages,
			'type'      => 'array',
			'prev_text' => '&lsaquo;',
			'next_text' => '&rsaquo;',
			'add_args'  => array_diff_key( wp_unslash( $_GET ), array( $page_param => 1 ) ), // phpcs:ignore
		)
	);
	if ( $links ) {
		echo '<nav class="pagination" aria-label="Halaman">' . wp_kses_post( implode( '', $links ) ) . '</nav>';
	}
}
