<?php
/**
 * Kartu artikel.
 */
?>
<a class="card card--post reveal" href="<?php the_permalink(); ?>">
	<div class="post-thumb">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( fc_image( 'banner-image.jpeg' ) ); ?>" alt="" loading="lazy" decoding="async">
		<?php endif; ?>
	</div>
	<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
	<h3><?php the_title(); ?></h3>
	<p class="post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
</a>
