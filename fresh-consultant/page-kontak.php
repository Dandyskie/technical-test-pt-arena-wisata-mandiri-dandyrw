<?php
/**
 * Halaman Kontak (slug: kontak) dengan formulir AJAX.
 */
get_header();
the_post();
?>

<section class="hero hero--page">
	<div class="container">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<div class="container contact-layout">
	<div class="panel prose reveal">
		<?php the_content(); ?>
		<p><strong>Alamat</strong><br>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, DIY 55162</p>
		<p><strong>Telepon</strong><br><a href="tel:0274422186">(0274) 422-1886</a></p>
		<p><strong>Email</strong><br><a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a></p>
	</div>

	<form class="side-form js-ajax-form reveal" novalidate>
		<h3>Kirim Pesan</h3>
		<input type="hidden" name="form_type" value="kontak">
		<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
		<div class="field">
			<label for="k-nama">Nama <span>*</span></label>
			<input id="k-nama" name="nama" type="text" required minlength="3" placeholder="Nama lengkap">
			<small class="err"></small>
		</div>
		<div class="field">
			<label for="k-email">Email <span>*</span></label>
			<input id="k-email" name="email" type="email" required placeholder="email@perusahaan.com">
			<small class="err"></small>
		</div>
		<div class="field">
			<label for="k-catatan">Pesan</label>
			<textarea id="k-catatan" name="catatan" rows="4" placeholder="Tulis pesan Anda"></textarea>
		</div>
		<button class="btn btn-primary btn-block" type="submit"><span class="btn-label">Kirim Pesan</span></button>
	</form>
</div>

<?php get_footer(); ?>
