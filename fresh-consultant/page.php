<?php
/**
 * Halaman statis umum (Tentang Kami, dll).
 */
get_header();
the_post();

get_template_part( 'template-parts/hero', null, array( 'title' => get_the_title(), 'size' => 'sm' ) );
?>

<div class="container page-content">
	<div class="panel prose"><?php the_content(); ?></div>
</div>

<?php get_footer(); ?>
