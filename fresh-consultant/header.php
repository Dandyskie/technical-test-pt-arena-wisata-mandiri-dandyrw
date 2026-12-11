<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
			<span class="logo-top">FRESH</span><span class="logo-bottom">Consultant</span>
		</a>
		<button class="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav">
			<span></span><span></span><span></span>
		</button>
		<nav class="main-nav" id="main-nav" aria-label="Menu utama">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'fc_fallback_menu',
				)
			);
			?>
			<a class="btn btn-primary nav-cta" href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>">Hubungi Kami</a>
		</nav>
	</div>
</header>

<main class="site-main">
