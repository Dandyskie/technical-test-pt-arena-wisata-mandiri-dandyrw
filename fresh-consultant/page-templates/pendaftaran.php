<?php
/**
 * Template Name: Pendaftaran Pelatihan
 */
get_header();

$prefill = '';
// Catatan: jangan pakai ?pelatihan= karena bentrok dengan query var post type "pelatihan" (menyebabkan 404).
if ( isset( $_GET['training'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
	$p = get_post( absint( $_GET['training'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $p && 'pelatihan' === $p->post_type ) {
		$prefill = $p->post_title;
	}
}
?>

<section class="container reg-wrap">
	<div class="reg-card reveal">
		<div class="reg-side">
			<h1 class="sr-only">Pendaftaran Pelatihan</h1>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/image/pendaftaran-image.jpeg' ); ?>" alt="Petugas K3 memegang tablet" width="1752" height="2336" decoding="async">
		</div>

		<div class="reg-body">
			<h2>Daftarkan kebutuhan pelatihan Anda</h2>

			<div class="steps" aria-hidden="true">
				<span class="bar active"></span><span class="bar"></span><span class="bar"></span>
			</div>
			<div class="steps-label">
				<span id="step-text">Langkah 1 dari 3</span>
				<span id="step-name">Kebutuhan Pelatihan</span>
			</div>

			<form class="js-ajax-form js-steps" novalidate>
				<input type="hidden" name="form_type" value="pendaftaran">
				<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

				<fieldset class="step is-active" data-name="Informasi Pelatihan">
					<legend>Informasi Pelatihan</legend>
					<div class="grid-2">
						<div class="field">
							<label for="judul">Judul Pelatihan <span>*</span></label>
							<input id="judul" name="judul" type="text" required value="<?php echo esc_attr( $prefill ); ?>" placeholder="Masukkan judul pelatihan">
							<small class="err"></small>
						</div>
						<div class="field">
							<label for="peserta">Jumlah Peserta <span>*</span></label>
							<input id="peserta" name="peserta" type="number" min="1" required placeholder="Contoh : 10 Peserta">
							<small class="err"></small>
						</div>
					</div>
					<div class="field">
						<label for="perusahaan">Nama Perusahaan <span>*</span></label>
						<input id="perusahaan" name="perusahaan" type="text" required placeholder="Masukkan nama perusahaan">
						<small class="err"></small>
					</div>
				</fieldset>

				<fieldset class="step" data-name="Data Kontak">
					<legend>Data Kontak (PIC)</legend>
					<div class="field">
						<label for="nama">Nama Lengkap <span>*</span></label>
						<input id="nama" name="nama" type="text" required minlength="3" placeholder="Nama penanggung jawab">
						<small class="err"></small>
					</div>
					<div class="grid-2">
						<div class="field">
							<label for="email">Email <span>*</span></label>
							<input id="email" name="email" type="email" required placeholder="email@perusahaan.com">
							<small class="err"></small>
						</div>
						<div class="field">
							<label for="telepon">No. Telepon / WhatsApp <span>*</span></label>
							<input id="telepon" name="telepon" type="tel" required placeholder="08xxxxxxxxxx">
							<small class="err"></small>
						</div>
					</div>
				</fieldset>

				<fieldset class="step" data-name="Kebutuhan Pelatihan">
					<legend>Kebutuhan Pelatihan</legend>
					<div class="grid-2">
						<div class="field">
							<label for="jadwal">Perkiraan Jadwal</label>
							<input id="jadwal" name="jadwal" type="date">
						</div>
						<div class="field">
							<label for="lokasi">Lokasi Pelaksanaan</label>
							<input id="lokasi" name="lokasi" type="text" placeholder="Kota / alamat">
						</div>
					</div>
					<div class="field">
						<label for="catatan">Catatan Tambahan</label>
						<textarea id="catatan" name="catatan" rows="4" placeholder="Tuliskan kebutuhan khusus Anda"></textarea>
					</div>
				</fieldset>

				<div class="form-actions">
					<button type="button" class="btn btn-ghost js-prev" hidden>Sebelumnya</button>
					<button type="button" class="btn btn-primary js-next">Selanjutnya &rsaquo;</button>
					<button type="submit" class="btn btn-primary js-submit" hidden><span class="btn-label">Kirim Pendaftaran</span></button>
				</div>
			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
