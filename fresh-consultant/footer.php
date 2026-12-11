</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a class="site-logo site-logo--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="logo-top">FRESH</span><span class="logo-bottom">Consultant</span>
			</a>
			<h3>PT FRESH GALANG MANDIRI</h3>
			<p class="footer-address">No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
			<div class="footer-badges">
				<div><small>Terdaftar di</small><span class="badge">APJK3 INDONESIA</span></div>
				<div><small>Tersertifikasi</small><span class="badge">ISO 9001</span> <span class="badge">ISO 45001</span></div>
			</div>
		</div>

		<div class="footer-nav">
			<h4>Navigasi</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
				<li><a href="<?php echo esc_url( fc_page_url( 'tentang-kami' ) ); ?>">Tentang Kami</a></li>
				<li><a href="<?php echo esc_url( fc_page_url( 'kontak' ) ); ?>">Kontak</a></li>
				<li><a href="<?php echo esc_url( fc_page_url( 'artikel' ) ); ?>">Artikel</a></li>
				<li><a href="<?php echo esc_url( fc_page_url( 'aktivitas' ) ); ?>">Aktivitas</a></li>
			</ul>
		</div>

		<div class="footer-help">
			<h4>Butuh bantuan?</h4>
			<div class="help-item">
				<span class="help-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
				<p><strong>Kontak</strong><br><a href="tel:0274422186">(0274) 422-1886</a></p>
			</div>
			<div class="help-item">
				<span class="help-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
				<p><strong>Email</strong><br><a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a></p>
			</div>
		</div>
	</div>

	<div class="container footer-bottom">
		<span>Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</span>
		<div class="socials" aria-label="Media sosial">
			<a href="#" aria-label="LinkedIn">in</a>
			<a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/></svg></a>
			<a href="#" aria-label="Facebook">f</a>
			<a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.200 0-7.800.4A2.500 2.500 0 0 0 2.400 7.200C2 8.800 2 12 2 12s0 3.200.4 4.800a2.500 2.500 0 0 0 1.800 1.800C5.800 19 12 19 12 19s6.200 0 7.800-.4a2.500 2.500 0 0 0 1.800-1.800c.4-1.600.4-4.800.4-4.800s0-3.200-.4-4.800zM10 15V9l5.200 3L10 15z"/></svg></a>
			<a href="#" aria-label="TikTok">tt</a>
		</div>
	</div>
</footer>

<button class="to-top" id="to-top" aria-label="Kembali ke atas" hidden>&uarr;</button>
<div class="toast-wrap" id="toast-wrap" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
