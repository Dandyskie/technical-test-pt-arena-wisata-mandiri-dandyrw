<?php
/**
 * Handler form pendaftaran & kontak (AJAX) + validasi di sisi server.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_handle_form() {
	if ( ! check_ajax_referer( 'fc_form', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.' ), 403 );
	}

	// Honeypot anti-spam.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success( array( 'message' => 'Terima kasih.' ) );
	}

	$type = isset( $_POST['form_type'] ) && 'kontak' === $_POST['form_type'] ? 'kontak' : 'pendaftaran';

	$data = array(
		'judul'      => isset( $_POST['judul'] ) ? sanitize_text_field( wp_unslash( $_POST['judul'] ) ) : '',
		'peserta'    => isset( $_POST['peserta'] ) ? absint( $_POST['peserta'] ) : 0,
		'perusahaan' => isset( $_POST['perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['perusahaan'] ) ) : '',
		'nama'       => isset( $_POST['nama'] ) ? sanitize_text_field( wp_unslash( $_POST['nama'] ) ) : '',
		'email'      => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'telepon'    => isset( $_POST['telepon'] ) ? sanitize_text_field( wp_unslash( $_POST['telepon'] ) ) : '',
		'jadwal'     => isset( $_POST['jadwal'] ) ? sanitize_text_field( wp_unslash( $_POST['jadwal'] ) ) : '',
		'lokasi'     => isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '',
		'catatan'    => isset( $_POST['catatan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['catatan'] ) ) : '',
	);

	$errors = array();
	if ( strlen( $data['nama'] ) < 3 ) {
		$errors['nama'] = 'Nama minimal 3 karakter.';
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors['email'] = 'Format email tidak valid.';
	}
	if ( 'pendaftaran' === $type ) {
		if ( '' === $data['judul'] ) {
			$errors['judul'] = 'Judul pelatihan wajib diisi.';
		}
		if ( $data['peserta'] < 1 ) {
			$errors['peserta'] = 'Jumlah peserta minimal 1.';
		}
		if ( '' === $data['perusahaan'] ) {
			$errors['perusahaan'] = 'Nama perusahaan wajib diisi.';
		}
		if ( ! preg_match( '/^[0-9+\-\s()]{8,20}$/', $data['telepon'] ) ) {
			$errors['telepon'] = 'Nomor telepon tidak valid.';
		}
	}

	if ( $errors ) {
		wp_send_json_error(
			array(
				'message' => 'Periksa kembali isian formulir.',
				'errors'  => $errors,
			),
			422
		);
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'publish',
			'post_title'  => sprintf( '[%s] %s - %s', ucfirst( $type ), $data['nama'], $data['judul'] ? $data['judul'] : 'Pertanyaan umum' ),
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => 'Terjadi kesalahan di server. Silakan coba lagi.' ), 500 );
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, 'fc_' . $key, $value );
	}
	update_post_meta( $post_id, 'fc_type', $type );

	$body = '';
	foreach ( $data as $key => $value ) {
		$body .= ucfirst( $key ) . ': ' . $value . "\n";
	}
	wp_mail( get_option( 'admin_email' ), 'Formulir baru: ' . $type, $body );

	wp_send_json_success( array( 'message' => 'Terima kasih! Data Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.' ) );
}
add_action( 'wp_ajax_fc_form', 'fc_handle_form' );
add_action( 'wp_ajax_nopriv_fc_form', 'fc_handle_form' );

function fc_localize_script() {
	wp_localize_script(
		'fc-main',
		'FC',
		array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'fc_form' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_localize_script', 20 );
