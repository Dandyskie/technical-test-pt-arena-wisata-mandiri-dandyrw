<?php
/**
 * Halaman Artikel (daftar posting).
 */
get_header();
$fallback = get_template_directory_uri() . '/assets/image/banner-image.jpeg';
?>

<section class="hero hero--page">
	<div class="container">
		<h1>Artikel</h1>
	</div>
</section>

<section class="container list-section">
	<?php if ( have_posts() ) : ?>
		<div class="card-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<a class="card card--post reveal" href="<?php the_permalink(); ?>">
					<div class="post-thumb">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( $fallback ); ?>" alt="" loading="lazy" decoding="async">
						<?php endif; ?>
					</div>
					<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
					<h3><?php the_title(); ?></h3>
					<p class="post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
				</a>
			<?php endwhile; ?>
		</div>
		<nav class="pagination"><?php echo wp_kses_post( paginate_links( array( 'prev_text' => '&lsaquo;', 'next_text' => '&rsaquo;' ) ) ); ?></nav>
	<?php else : ?>
		<p class="empty">Belum ada artikel.</p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
