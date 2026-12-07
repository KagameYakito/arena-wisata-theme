document.addEventListener('DOMContentLoaded', function () {
	// Hamburger mobile
	var toggle = document.getElementById('navToggle');
	var mobile = document.getElementById('navMobile');
	if (toggle && mobile) {
		toggle.addEventListener('click', function () {
			var open = mobile.classList.toggle('hidden') === false;
			toggle.setAttribute('aria-expanded', open);
		});
	}
	// Reveal on scroll
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target); }
		});
	}, { threshold: 0.15 });
	document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
	// Filter chips toggle
	document.querySelectorAll('.filter-chip').forEach(function (chip) {
		chip.addEventListener('click', function () {
			chip.classList.toggle('ring-2');
			chip.classList.toggle('ring-brand/30');
		});
	});
	// Tab navigation (Detail Pelatihan)
	var tabBtns = document.querySelectorAll('.tab-btn');
	var tabPanels = document.querySelectorAll('.tab-panel');
	tabBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var target = btn.getAttribute('data-tab');
			tabBtns.forEach(function (b) {
				b.classList.remove('border-brand', 'text-brand');
				b.classList.add('border-transparent', 'text-slate-500');
			});
			btn.classList.add('border-brand', 'text-brand');
			btn.classList.remove('border-transparent', 'text-slate-500');
			tabPanels.forEach(function (p) {
				if (p.getAttribute('data-panel') === target) {
					p.classList.remove('hidden');
					p.classList.add('animate-fadeIn');
				} else {
					p.classList.add('hidden');
				}
			});
		});
	});
	// Accordion (Kurikulum)
	document.querySelectorAll('.accordion-toggle').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var content = btn.nextElementSibling;
			var icon = btn.querySelector('.accordion-icon');
			content.classList.toggle('hidden');
			icon.classList.toggle('rotate-180');
		});
	});
	// --- Toast Notification System ---
	function showToast(message, type = 'success') {
		var container = document.getElementById('toast-container');
		if (!container) return;

		var toast = document.createElement('div');
		var colors = type === 'success' 
			? 'bg-green-500 text-white' 
			: 'bg-red-500 text-white';
		var icon = type === 'success'
			? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
			: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';

		toast.className = `toast flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg ${colors} text-sm font-medium`;
		toast.innerHTML = `${icon} <span>${message}</span>`;

		container.appendChild(toast);

		// Auto remove after 3 seconds
		setTimeout(function() {
			toast.classList.add('hiding');
			setTimeout(function() { toast.remove(); }, 300);
		}, 3000);
	}

	// --- Form Validation & Submit ---
	var form = document.getElementById('daftar-form');
	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var valid = true;
			var emailInput = form.querySelector('input[name="email"]');
			var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

			// Reset border
			form.querySelectorAll('input, textarea').forEach(function(input) {
				input.classList.remove('border-red-500');
			});

			// Check required fields
			form.querySelectorAll('[required]').forEach(function (input) {
				if (!input.value.trim()) {
					input.classList.add('border-red-500');
					valid = false;
				}
			});

			// Check email format
			if (emailInput && emailInput.value && !emailRegex.test(emailInput.value)) {
				emailInput.classList.add('border-red-500');
				showToast('Format email tidak valid!', 'error');
				valid = false;
			}

			if (valid) {
				showToast('Pendaftaran berhasil! Tim kami akan menghubungi Anda.', 'success');
				form.reset();
			} else {
				showToast('Mohon lengkapi data dengan benar.', 'error');
			}
		});
	}

	// --- Pagination Interactivity (Revised) ---
	document.querySelectorAll('nav[aria-label="Navigasi halaman"]').forEach(function(nav) {
		var buttons = Array.from(nav.querySelectorAll('button'));
		// Filter tombol angka (yang tidak punya aria-label)
		var numBtns = buttons.filter(function(b) { return !b.hasAttribute('aria-label'); });
		var prevBtn = buttons.find(function(b) { return b.getAttribute('aria-label') === 'Sebelumnya'; });
		var nextBtn = buttons.find(function(b) { return b.getAttribute('aria-label') === 'Berikutnya'; });

		// Fungsi untuk mengubah tampilan tombol aktif
		function updateActiveState(index) {
			numBtns.forEach(function(b) {
				// Reset ke style putih
				b.className = 'w-9 h-9 rounded-full text-sm font-semibold transition bg-white text-slate-600 border border-slate-200 hover:border-brand hover:text-brand';
			});
			// Set style biru untuk yang aktif
			if (numBtns[index]) {
				numBtns[index].className = 'w-9 h-9 rounded-full text-sm font-semibold transition bg-brand text-white shadow-md transform scale-105';
			}
		}

		// Set state awal (default halaman 2 / index 1 sesuai HTML kita)
		var activeIndex = 1; 
		updateActiveState(activeIndex);

		// 1. Klik Angka Langsung
		numBtns.forEach(function(btn, idx) {
			btn.addEventListener('click', function() {
				activeIndex = idx;
				updateActiveState(activeIndex);
			});
		});

		// 2. Klik Panah Sebelumnya (Looping: 1 -> 5)
		if (prevBtn) {
			prevBtn.addEventListener('click', function() {
				activeIndex = (activeIndex - 1 + numBtns.length) % numBtns.length;
				updateActiveState(activeIndex);
			});
		}

		// 3. Klik Panah Berikutnya (Looping: 5 -> 1)
		if (nextBtn) {
			nextBtn.addEventListener('click', function() {
				activeIndex = (activeIndex + 1) % numBtns.length;
				updateActiveState(activeIndex);
			});
		}
	});

	// --- Navbar Scroll Effect ---
	var header = document.querySelector('header');
	if (header) {
		window.addEventListener('scroll', function() {
			if (window.scrollY > 20) {
				// Pas di-scroll: Navbar jadi putih solid + ada bayangan
				header.classList.add('shadow-md', 'bg-white');
				header.classList.remove('bg-white/95');
			} else {
				// Pas di paling atas: Navbar agak transparan, no shadow
				header.classList.remove('shadow-md', 'bg-white');
				header.classList.add('bg-white/95');
			}
		});
	}

	// --- Multi-step Form (Halaman Pendaftaran) ---
	(function () {
		var form = document.getElementById('daftar-multi');
		if (!form) return;

		var panels = form.querySelectorAll('.step-panel');
		var btnPrev = document.getElementById('btn-prev');
		var btnNext = document.getElementById('btn-next');
		var btnSubmit = document.getElementById('btn-submit');
		var progressBar = document.getElementById('progress-bar');
		var dots = document.querySelectorAll('.step-circle');
		var labels = document.querySelectorAll('.step-label');
		var lines = document.querySelectorAll('.step-line');
		var current = 1;
		var total = 3;

		function validateStep(step) {
			var panel = form.querySelector('.step-panel[data-panel="' + step + '"]');
			var ok = true;
			panel.querySelectorAll('[required]').forEach(function (input) {
				input.classList.remove('border-red-500');
				if (input.type === 'radio') {
					var group = panel.querySelectorAll('input[name="' + input.name + '"]');
					var anyChecked = Array.from(group).some(function (r) { return r.checked; });
					if (!anyChecked) ok = false;
				} else if (input.type === 'checkbox') {
					if (!input.checked) ok = false;
				} else if (!input.value.trim()) {
					input.classList.add('border-red-500');
					ok = false;
				}
			});
			// email regex khusus step 1
			if (step === 1) {
				var email = panel.querySelector('input[name="email"]');
				if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
					email.classList.add('border-red-500');
					ok = false;
				}
			}
			return ok;
		}

		function fillReview() {
			var fields = ['nama', 'email', 'hp', 'perusahaan', 'jenis', 'tanggal', 'jumlah'];
			fields.forEach(function (f) {
				var el = form.querySelector('[name="' + f + '"]');
				var box = document.querySelector('[data-review="' + f + '"]');
				if (el && box) box.textContent = el.value || '-';
			});
			var metode = form.querySelector('input[name="metode"]:checked');
			var boxM = document.querySelector('[data-review="metode"]');
			if (boxM) boxM.textContent = metode ? metode.value : '-';
		}

		function showStep(n) {
			panels.forEach(function (p) {
				p.classList.toggle('hidden', Number(p.getAttribute('data-panel')) !== n);
			});
			// update dots
			dots.forEach(function (d) {
				var s = Number(d.getAttribute('data-step'));
				var active = s === n;
				var done = s < n;
				d.className = 'step-circle w-10 h-10 grid place-items-center rounded-full font-bold text-sm transition-all duration-300 ' +
					(active ? 'bg-brand text-white ring-4 ring-brand/20' : done ? 'bg-accent text-white' : 'bg-slate-200 text-slate-500');
				if (done) d.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>';
			});
			// update labels
			labels.forEach(function (l, i) {
				l.classList.toggle('text-brand', i + 1 === n);
				l.classList.toggle('text-slate-400', i + 1 !== n);
			});
			// update lines
			lines.forEach(function (ln) {
				var s = Number(ln.getAttribute('data-line'));
				ln.classList.toggle('bg-brand', s < n);
				ln.classList.toggle('bg-slate-200', s >= n);
			});
			// progress bar
			progressBar.style.width = (n / total * 100) + '%';
			// buttons
			btnPrev.classList.toggle('hidden', n === 1);
			btnPrev.classList.toggle('inline-flex', n !== 1);
			btnNext.classList.toggle('hidden', n === total);
			btnSubmit.classList.toggle('hidden', n !== total);
			if (n === total) fillReview();
		}

		btnNext.addEventListener('click', function () {
			if (validateStep(current)) {
				current++;
				showStep(current);
			} else {
				if (typeof showToast === 'function') showToast('Lengkapi data yang wajib diisi.', 'error');
			}
		});

		btnPrev.addEventListener('click', function () {
			current--;
			showStep(current);
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (validateStep(3)) {
				if (typeof showToast === 'function') showToast('Pendaftaran berhasil dikirim! Tim kami akan menghubungi Anda.', 'success');
				form.reset();
				current = 1;
				showStep(1);
			} else {
				if (typeof showToast === 'function') showToast('Centang persetujuan terlebih dahulu.', 'error');
			}
		});

		showStep(1);
	})();
});