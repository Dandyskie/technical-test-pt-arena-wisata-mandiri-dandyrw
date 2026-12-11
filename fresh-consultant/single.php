<?php
/**
 * Detail artikel.
 */
get_header();
the_post();

get_template_part( 'template-parts/hero', null, array( 'title' => get_the_title(), 'kicker' => get_the_date(), 'size' => 'sm' ) );
?>

<div class="container page-content">
	<article class="panel prose">
		<?php the_content(); ?>
		<p><a class="btn btn-primary" href="<?php echo esc_url( fc_page_url( 'artikel' ) ); ?>">&lsaquo; Kembali ke Artikel</a></p>
	</article>
</div>

<?php get_footer(); ?>
