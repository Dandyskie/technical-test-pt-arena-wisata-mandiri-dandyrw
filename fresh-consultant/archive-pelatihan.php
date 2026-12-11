<?php
/**
 * Halaman daftar program pelatihan.
 */
get_header();

// phpcs:disable WordPress.Security.NonceVerification
$q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$mode  = isset( $_GET['mode'] ) ? sanitize_text_field( wp_unslash( $_GET['mode'] ) ) : '';
$kota  = isset( $_GET['kota'] ) ? sanitize_text_field( wp_unslash( $_GET['kota'] ) ) : '';
$jenis = isset( $_GET['jenis'] ) ? sanitize_title( wp_unslash( $_GET['jenis'] ) ) : '';
$urut  = isset( $_GET['urut'] ) ? sanitize_key( wp_unslash( $_GET['urut'] ) ) : '';
// phpcs:enable

$kota_list = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' );

$sections = array(
	'sertifikasi'     => array( 'Sertifikasi', 'page_sert' ),
	'non-sertifikasi' => array( 'Non Sertifikasi', 'page_non' ),
);
?>

<section class="hero hero--archive">
	<div class="container">
		<p class="hero-kicker">Program Pelatihan</p>
		<h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</section>

<section class="container search-wrap">
	<form class="search-card" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
		<div class="search-row">
			<input type="search" name="q" value="<?php echo esc_attr( $q ); ?>" placeholder="Cari nama pelatihan..." aria-label="Cari pelatihan">
			<button class="btn btn-primary" type="submit">Cari Pelatihan</button>
		</div>
		<div class="filter-row">
			<select name="jenis" aria-label="Jenis">
				<option value="">Semua Jenis</option>
				<option value="sertifikasi" <?php selected( $jenis, 'sertifikasi' ); ?>>Sertifikasi</option>
				<option value="non-sertifikasi" <?php selected( $jenis, 'non-sertifikasi' ); ?>>Non Sertifikasi</option>
			</select>
			<select name="mode" aria-label="Mode">
				<option value="">Semua Mode</option>
				<option value="Online" <?php selected( $mode, 'Online' ); ?>>Online</option>
				<option value="Offline" <?php selected( $mode, 'Offline' ); ?>>Offline</option>
			</select>
			<select name="kota" aria-label="Lokasi">
				<option value="">Semua Lokasi</option>
				<?php foreach ( $kota_list as $k ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $kota, $k ); ?>><?php echo esc_html( $k ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="urut" aria-label="Urutkan">
				<option value="">Terbaru</option>
				<option value="az" <?php selected( $urut, 'az' ); ?>>Nama A-Z</option>
				<option value="za" <?php selected( $urut, 'za' ); ?>>Nama Z-A</option>
			</select>
			<?php if ( $q || $mode || $kota || $jenis || $urut ) : ?>
				<a class="reset-link" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Reset</a>
			<?php endif; ?>
		</div>
	</form>
</section>

<?php foreach ( $sections as $slug => $def ) : ?>
	<?php $query = fc_training_query( $slug, $def[1] ); ?>
	<section class="container list-section" id="<?php echo esc_attr( $slug ); ?>">
		<h2 class="section-title reveal"><?php echo esc_html( $def[0] ); ?></h2>
		<?php if ( $query->have_posts() ) : ?>
			<div class="card-grid">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					get_template_part( 'template-parts/card', 'pelatihan' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php fc_pagination( $query, $def[1] ); ?>
		<?php else : ?>
			<p class="empty">Tidak ada pelatihan yang cocok dengan pencarian Anda.</p>
		<?php endif; ?>
	</section>
<?php endforeach; ?>

<?php get_footer(); ?>
