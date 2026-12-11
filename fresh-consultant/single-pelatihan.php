<?php
/**
 * Halaman detail pelatihan.
 */
get_header();
the_post();

$pid     = get_the_ID();
$mode    = get_post_meta( $pid, 'fc_mode', true );
$lokasi  = get_post_meta( $pid, 'fc_lokasi', true );
$durasi  = get_post_meta( $pid, 'fc_durasi', true );
$jadwal  = fc_lines( $pid, 'fc_jadwal' );
$terms   = get_the_terms( $pid, 'jenis_pelatihan' );
$jenis   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';

$lists = array(
	'modul'       => array( 'Modul yang Dipelajari', 'fc_modul' ),
	'persyaratan' => array( 'Persyaratan Peserta', 'fc_persyaratan' ),
	'fasilitas'   => array( 'Fasilitas', 'fc_fasilitas' ),
	'metode'      => array( 'Training Method', 'fc_metode' ),
);
?>

<section class="hero hero--single">
	<div class="container hero-grid">
		<div class="hero-text">
			<?php if ( $jenis ) : ?><span class="chip chip-light"><?php echo esc_html( $jenis ); ?></span><?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p class="hero-meta">
				<?php echo esc_html( implode( ' • ', array_filter( array( $mode, $lokasi, $durasi ) ) ) ); ?>
			</p>
			<a class="btn btn-light" href="<?php echo esc_url( add_query_arg( 'pelatihan', $pid, home_url( '/pendaftaran/' ) ) ); ?>">Daftar Pelatihan</a>
		</div>
		<div class="hero-media">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/image/engineer-image.jpeg' ); ?>" alt="Pekerja konstruksi menggunakan tablet" width="1752" height="2336" decoding="async">
		</div>
	</div>
</section>

<div class="container single-layout">
	<div class="single-main">
		<nav class="tabs" aria-label="Navigasi bagian">
			<a href="#tentang" class="active">Tentang</a>
			<a href="#modul">Modul</a>
			<a href="#persyaratan">Persyaratan</a>
			<a href="#fasilitas">Fasilitas</a>
			<a href="#metode">Metode</a>
			<a href="#jadwal">Jadwal</a>
		</nav>

		<section class="panel reveal" id="tentang">
			<h2>Tentang Pelatihan</h2>
			<div class="prose"><?php the_content(); ?></div>
		</section>

		<?php foreach ( $lists as $id => $def ) : ?>
			<?php $items = fc_lines( $pid, $def[1] ); ?>
			<?php if ( $items ) : ?>
				<section class="panel reveal" id="<?php echo esc_attr( $id ); ?>">
					<h2><?php echo esc_html( $def[0] ); ?></h2>
					<ul class="check-list">
						<?php foreach ( $items as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( $jadwal ) : ?>
			<section class="panel reveal" id="jadwal">
				<h2>Jadwal Pelatihan Tersedia</h2>
				<div class="table-wrap">
					<table class="schedule">
						<thead><tr><th>Tanggal</th><th>Lokasi</th><th>Kuota</th></tr></thead>
						<tbody>
							<?php foreach ( $jadwal as $row ) : ?>
								<?php $cols = array_pad( array_map( 'trim', explode( '|', $row ) ), 3, '' ); ?>
								<tr>
									<td><?php echo esc_html( $cols[0] ); ?></td>
									<td><?php echo esc_html( $cols[1] ); ?></td>
									<td><?php echo esc_html( $cols[2] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</section>
		<?php endif; ?>
	</div>

	<aside class="single-side">
		<form class="side-form js-ajax-form" novalidate>
			<h3>Tertarik dengan pelatihan ini?</h3>
			<input type="hidden" name="form_type" value="kontak">
			<input type="hidden" name="judul" value="<?php echo esc_attr( get_the_title() ); ?>">
			<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
			<div class="field">
				<label for="s-nama">Nama <span>*</span></label>
				<input id="s-nama" name="nama" type="text" required minlength="3" placeholder="Nama lengkap">
				<small class="err"></small>
			</div>
			<div class="field">
				<label for="s-email">Email <span>*</span></label>
				<input id="s-email" name="email" type="email" required placeholder="email@perusahaan.com">
				<small class="err"></small>
			</div>
			<div class="field">
				<label for="s-catatan">Pesan</label>
				<textarea id="s-catatan" name="catatan" rows="3" placeholder="Tulis pertanyaan Anda"></textarea>
			</div>
			<button class="btn btn-primary btn-block" type="submit"><span class="btn-label">Kirim Pertanyaan</span></button>
		</form>
	</aside>
</div>

<?php
$related = new WP_Query(
	array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 3,
		'post__not_in'   => array( $pid ),
		'orderby'        => 'rand',
	)
);
if ( $related->have_posts() ) :
	?>
	<section class="container list-section">
		<h2 class="section-title reveal">Pelatihan yang Mungkin Anda Butuhkan</h2>
		<div class="card-grid">
			<?php
			while ( $related->have_posts() ) :
				$related->the_post();
				get_template_part( 'template-parts/card', 'pelatihan' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
