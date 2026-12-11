<?php
/**
 * Fungsi tema Fresh Consultant.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/seed.php';

/** URL halaman berdasarkan slug, atau '#' kalau halamannya belum ada. */
function fc_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : '#';
}

/** URL file di assets/image/. */
function fc_image( $file ) {
	return get_template_directory_uri() . '/assets/image/' . ltrim( $file, '/' );
}

/** Link ke halaman pendaftaran untuk satu pelatihan (param `training`, bukan `pelatihan`). */
function fc_registration_url( $training_id = 0 ) {
	$url = fc_page_url( 'pendaftaran' );
	return $training_id ? add_query_arg( 'training', (int) $training_id, $url ) : $url;
}

/** Menu cadangan kalau menu belum dibuat di dashboard. */
function fc_fallback_menu() {
	$items = array(
		'Beranda'      => home_url( '/' ),
		'Tentang Kami' => fc_page_url( 'tentang-kami' ),
		'Pelatihan'    => get_post_type_archive_link( 'pelatihan' ),
		'Artikel'      => fc_page_url( 'artikel' ),
		'Aktivitas'    => fc_page_url( 'aktivitas' ),
		'Kontak'       => fc_page_url( 'kontak' ),
	);
	echo '<ul>';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function fc_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
			'footer'  => __( 'Menu Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_setup' );

/** Versi aset = waktu ubah file, supaya browser selalu memuat versi terbaru. */
function fc_asset_ver( $path ) {
	$file = get_template_directory() . '/' . $path;
	return file_exists( $file ) ? (string) filemtime( $file ) : FC_VERSION;
}

function fc_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fc-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fc-fonts' ), fc_asset_ver( 'assets/css/main.css' ) );
	wp_enqueue_script( 'fc-main', get_template_directory_uri() . '/assets/js/main.js', array(), fc_asset_ver( 'assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );
