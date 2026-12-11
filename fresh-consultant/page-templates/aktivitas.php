<?php
/**
 * Template Name: Aktivitas
 */
get_header();
the_post();

$img   = fc_image( '' );
$items = array(
	array( 'banner-image.jpeg', 'Pelatihan K3 Konstruksi', 'Peserta mempelajari pembacaan gambar kerja dan prosedur keselamatan di area proyek.' ),
	array( 'engineer-image.jpeg', 'Inspeksi Lapangan', 'Kegiatan inspeksi dan identifikasi bahaya di lokasi pekerjaan gedung bertingkat.' ),
	array( 'pendaftaran-image.jpeg', 'Pelatihan Berbasis Digital', 'Pemanfaatan perangkat digital dalam pelaporan dan pemantauan keselamatan kerja.' ),
	array( 'banner-image.jpeg', 'Diskusi Studi Kasus', 'Sesi diskusi kelompok membahas studi kasus kecelakaan kerja dan pencegahannya.' ),
	array( 'engineer-image.jpeg', 'Praktik Lapangan', 'Praktik langsung penggunaan APD dan prosedur kerja aman.' ),
	array( 'pendaftaran-image.jpeg', 'Ujian Sertifikasi', 'Peserta mengikuti evaluasi akhir sebagai syarat penerbitan sertifikat.' ),
);
?>

<?php
get_template_part( 'template-parts/hero', null, array( 'title' => get_the_title(), 'kicker' => 'Dokumentasi Kegiatan', 'size' => 'sm' ) );
?>

<section class="container list-section">
	<div class="card-grid">
		<?php foreach ( $items as $it ) : ?>
			<figure class="card card--photo reveal">
				<div class="post-thumb">
					<img src="<?php echo esc_url( $img . $it[0] ); ?>" alt="<?php echo esc_attr( $it[1] ); ?>" loading="lazy" decoding="async">
				</div>
				<figcaption>
					<h3><?php echo esc_html( $it[1] ); ?></h3>
					<p class="post-excerpt"><?php echo esc_html( $it[2] ); ?></p>
				</figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</section>

<?php get_footer(); ?>
