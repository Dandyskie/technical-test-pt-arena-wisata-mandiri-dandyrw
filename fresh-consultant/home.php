<?php
/**
 * Halaman Artikel (daftar posting).
 */
get_header();

get_template_part( 'template-parts/hero', null, array( 'title' => 'Artikel', 'kicker' => 'Informasi seputar K3', 'size' => 'sm' ) );
?>

<section class="container list-section">
	<?php if ( have_posts() ) : ?>
		<div class="card-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>
		<nav class="pagination"><?php echo wp_kses_post( paginate_links( array( 'prev_text' => '&lsaquo;', 'next_text' => '&rsaquo;' ) ) ); ?></nav>
	<?php else : ?>
		<p class="empty">Belum ada artikel.</p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
