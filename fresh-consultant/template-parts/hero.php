<?php
/**
 * Hero dengan banner (dipakai semua halaman).
 *
 * Argumen ($args):
 *  - kicker : teks kecil di atas judul
 *  - title  : judul (boleh HTML sederhana)
 *  - meta   : teks di bawah judul
 *  - chip   : label kecil (mis. jenis pelatihan)
 *  - cta    : array( 'label' => '', 'url' => '' )
 *  - media  : URL gambar di sisi kanan (opsional)
 *  - size   : 'lg' (default) atau 'sm'
 */
$args  = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'kicker' => '',
		'title'  => '',
		'meta'   => '',
		'chip'   => '',
		'cta'    => array(),
		'media'  => '',
		'size'   => 'lg',
	)
);
?>
<section class="hero hero--<?php echo esc_attr( $args['size'] ); ?>">
	<div class="container hero-grid<?php echo $args['media'] ? ' has-media' : ''; ?>">
		<div class="hero-text">
			<?php if ( $args['chip'] ) : ?><span class="chip chip-light"><?php echo esc_html( $args['chip'] ); ?></span><?php endif; ?>
			<?php if ( $args['kicker'] ) : ?><p class="hero-kicker"><?php echo esc_html( $args['kicker'] ); ?></p><?php endif; ?>
			<h1><?php echo wp_kses_post( $args['title'] ); ?></h1>
			<?php if ( $args['meta'] ) : ?><p class="hero-meta"><?php echo esc_html( $args['meta'] ); ?></p><?php endif; ?>
			<?php if ( ! empty( $args['cta']['url'] ) ) : ?>
				<a class="btn btn-light" href="<?php echo esc_url( $args['cta']['url'] ); ?>"><?php echo esc_html( $args['cta']['label'] ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $args['media'] ) : ?>
			<div class="hero-media">
				<img src="<?php echo esc_url( $args['media'] ); ?>" alt="" width="1752" height="2336" decoding="async">
			</div>
		<?php endif; ?>
	</div>
</section>
