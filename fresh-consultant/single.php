<?php
/**
 * Detail artikel.
 */
get_header();
the_post();
?>

<section class="hero hero--page">
	<div class="container">
		<p class="hero-kicker"><?php echo esc_html( get_the_date() ); ?></p>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<div class="container page-content">
	<article class="panel prose">
		<?php the_content(); ?>
		<p><a class="btn btn-primary" href="<?php echo esc_url( fc_page_url( 'artikel' ) ); ?>">&lsaquo; Kembali ke Artikel</a></p>
	</article>
</div>

<?php get_footer(); ?>
