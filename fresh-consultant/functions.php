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

function fc_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fc-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fc-fonts' ), FC_VERSION );
	wp_enqueue_script( 'fc-main', get_template_directory_uri() . '/assets/js/main.js', array(), FC_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );
