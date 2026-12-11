<?php
/**
 * Halaman statis umum (Tentang Kami, Artikel, Aktivitas, dll).
 */
get_header();
the_post();
?>

<section class="hero hero--page">
	<div class="container">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<div class="container page-content">
	<div class="panel prose"><?php the_content(); ?></div>
</div>

<?php get_footer(); ?>
