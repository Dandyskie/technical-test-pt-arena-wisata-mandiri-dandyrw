<?php
/**
 * Beranda sederhana: hero + pelatihan terbaru.
 */
get_header();
?>

<section class="hero hero--archive">
	<div class="container">
		<p class="hero-kicker">PT Fresh Galang Mandiri</p>
		<h1>Pelatihan &amp; Sertifikasi K3 untuk Tenaga Kerja Profesional</h1>
		<a class="btn btn-light" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Lihat Program Pelatihan</a>
	</div>
</section>

<section class="container list-section">
	<h2 class="section-title reveal">Pelatihan Terbaru</h2>
	<div class="card-grid">
		<?php
		$latest = new WP_Query(
			array(
				'post_type'      => 'pelatihan',
				'posts_per_page' => 6,
			)
		);
		while ( $latest->have_posts() ) :
			$latest->the_post();
			get_template_part( 'template-parts/card', 'pelatihan' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>

<?php get_footer(); ?>
