document.addEventListener('DOMContentLoaded', function () {
	'use strict';

	/* ---------- Toast ---------- */
	function toast(message, type) {
		var wrap = document.getElementById('toast-wrap');
		if (!wrap) return;
		var el = document.createElement('div');
		el.className = 'toast ' + (type || 'success');
		el.setAttribute('role', 'status');
		el.textContent = message;
		wrap.appendChild(el);
		setTimeout(function () {
			el.classList.add('out');
			setTimeout(function () { el.remove(); }, 300);
		}, 4500);
	}

	/* ---------- Mobile nav ---------- */
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('main-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* ---------- Header shadow & tombol kembali ke atas ---------- */
	var header = document.querySelector('.site-header');
	var toTop = document.getElementById('to-top');
	function onScroll() {
		var y = window.scrollY;
		if (header) header.classList.toggle('scrolled', y > 10);
		if (toTop) toTop.hidden = y < 400;
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
	if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

	/* ---------- Transisi fade saat pindah halaman ---------- */
	document.addEventListener('click', function (e) {
		var a = e.target.closest('a');
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
		var href = a.getAttribute('href');
		if (!href || href.charAt(0) === '#' || a.hostname !== location.hostname || /wp-admin|wp-login/.test(href)) return;
		e.preventDefault();
		document.body.classList.add('leaving');
		setTimeout(function () { location.href = a.href; }, 180);
	});
	window.addEventListener('pageshow', function () { document.body.classList.remove('leaving'); });

	/* ---------- Scroll reveal (dengan jeda bertahap per kartu) ---------- */
	document.querySelectorAll('.card-grid').forEach(function (grid) {
		grid.querySelectorAll('.reveal').forEach(function (el, i) {
			el.style.transitionDelay = (i % 3) * 90 + 'ms';
		});
	});
	var revealEls = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('in');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });
		revealEls.forEach(function (el) { io.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('in'); });
	}

	/* ---------- Tabs: highlight sesuai scroll ---------- */
	var tabLinks = document.querySelectorAll('.tabs a');
	if (tabLinks.length && 'IntersectionObserver' in window) {
		var map = {};
		tabLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
		var tabIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting && map[entry.target.id]) {
					tabLinks.forEach(function (a) { a.classList.remove('active'); });
					map[entry.target.id].classList.add('active');
				}
			});
		}, { rootMargin: '-30% 0px -60% 0px' });
		Object.keys(map).forEach(function (id) {
			var sec = document.getElementById(id);
			if (sec) tabIO.observe(sec);
		});
	}

	/* ---------- Validasi form ---------- */
	function validateField(input) {
		var field = input.closest('.field');
		if (!field) return true;
		var msg = '';
		var val = input.value.trim();

		if (input.required && !val) {
			msg = 'Kolom ini wajib diisi.';
		} else if (val && input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			msg = 'Format email tidak valid.';
		} else if (val && input.type === 'tel' && !/^[0-9+\-\s()]{8,20}$/.test(val)) {
			msg = 'Nomor telepon tidak valid.';
		} else if (val && input.type === 'number' && Number(val) < 1) {
			msg = 'Minimal 1.';
		} else if (val && input.minLength > 0 && val.length < input.minLength) {
			msg = 'Minimal ' + input.minLength + ' karakter.';
		}

		field.classList.toggle('has-error', !!msg);
		var err = field.querySelector('.err');
		if (err) err.textContent = msg;
		return !msg;
	}

	function validateScope(scope) {
		var ok = true;
		var firstBad = null;
		scope.querySelectorAll('input, textarea').forEach(function (input) {
			if (input.type === 'hidden' || input.classList.contains('hp')) return;
			if (!validateField(input)) {
				ok = false;
				if (!firstBad) firstBad = input;
			}
		});
		if (firstBad) firstBad.focus();
		return ok;
	}

	document.querySelectorAll('.js-ajax-form').forEach(function (form) {
		form.querySelectorAll('input, textarea').forEach(function (input) {
			input.addEventListener('blur', function () { validateField(input); });
			input.addEventListener('input', function () {
				if (input.closest('.field') && input.closest('.field').classList.contains('has-error')) validateField(input);
			});
		});

		/* ----- Multi-step ----- */
		var steps = form.querySelectorAll('.step');
		var current = 0;
		var btnNext = form.querySelector('.js-next');
		var btnPrev = form.querySelector('.js-prev');
		var btnSubmit = form.querySelector('.js-submit');
		var bars = document.querySelectorAll('.steps .bar');
		var stepText = document.getElementById('step-text');
		var stepName = document.getElementById('step-name');

		function showStep(i) {
			steps.forEach(function (s, idx) { s.classList.toggle('is-active', idx === i); });
			bars.forEach(function (b, idx) { b.classList.toggle('active', idx <= i); });
			if (stepText) stepText.textContent = 'Langkah ' + (i + 1) + ' dari ' + steps.length;
			if (stepName) stepName.textContent = steps[i].getAttribute('data-name');
			if (btnPrev) btnPrev.hidden = i === 0;
			if (btnNext) btnNext.hidden = i === steps.length - 1;
			if (btnSubmit) btnSubmit.hidden = i !== steps.length - 1;
		}

		if (steps.length) {
			showStep(0);
			btnNext.addEventListener('click', function () {
				if (validateScope(steps[current]) && current < steps.length - 1) {
					current++;
					showStep(current);
				}
			});
			btnPrev.addEventListener('click', function () {
				if (current > 0) {
					current--;
					showStep(current);
				}
			});
		}

		/* ----- Submit via AJAX ----- */
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			// Tekan Enter di langkah awal = lanjut ke langkah berikutnya.
			if (steps.length && current < steps.length - 1) {
				btnNext.click();
				return;
			}
			if (!validateScope(form)) {
				toast('Periksa kembali isian formulir Anda.', 'error');
				return;
			}

			var btn = form.querySelector('button[type="submit"]');
			var label = btn.querySelector('.btn-label');
			var oldText = label.textContent;
			btn.disabled = true;
			label.textContent = 'Mengirim...';
			label.classList.add('loading');

			var data = new FormData(form);
			data.append('action', 'fc_form');
			data.append('nonce', FC.nonce);

			fetch(FC.ajax, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(function (res) { return res.json(); })
				.then(function (json) {
					if (json.success) {
						toast(json.data.message, 'success');
						form.reset();
						if (steps.length) {
							current = 0;
							showStep(0);
						}
					} else {
						var d = json.data || {};
						if (d.errors) {
							Object.keys(d.errors).forEach(function (name) {
								var input = form.querySelector('[name="' + name + '"]');
								if (input && input.closest('.field')) {
									input.closest('.field').classList.add('has-error');
									input.closest('.field').querySelector('.err').textContent = d.errors[name];
								}
							});
						}
						toast(d.message || 'Gagal mengirim data.', 'error');
					}
				})
				.catch(function () {
					toast('Koneksi bermasalah. Silakan coba lagi.', 'error');
				})
				.finally(function () {
					btn.disabled = false;
					label.textContent = oldText;
					label.classList.remove('loading');
				});
		});
	});
});
