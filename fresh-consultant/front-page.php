<?php
/**
 * Beranda: hero + pelatihan terbaru.
 */
get_header();

get_template_part(
	'template-parts/hero',
	null,
	array(
		'kicker' => 'PT Fresh Galang Mandiri',
		'title'  => 'Pelatihan &amp; Sertifikasi K3 untuk Tenaga Kerja Profesional',
		'cta'    => array(
			'label' => 'Lihat Program Pelatihan',
			'url'   => get_post_type_archive_link( 'pelatihan' ),
		),
	)
);
?>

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
