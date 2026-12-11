<?php
/**
 * Halaman 404.
 */
get_header();

get_template_part( 'template-parts/hero', null, array( 'title' => 'Halaman Tidak Ditemukan', 'size' => 'sm' ) );
?>

<div class="container page-content">
	<div class="panel prose">
		<p>Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
		<p>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ke Beranda</a>
			<a class="btn btn-ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Lihat Pelatihan</a>
		</p>
	</div>
</div>

<?php get_footer(); ?>
