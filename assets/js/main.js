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

	// --- Pagination Interactivity (Simulasi) ---
	document.querySelectorAll('nav[aria-label="Navigasi halaman"]').forEach(function(nav) {
		var buttons = nav.querySelectorAll('button');
		buttons.forEach(function(btn) {
			btn.addEventListener('click', function() {
				// Cek apakah ini tombol angka (bukan panah prev/next)
				if (!btn.hasAttribute('aria-label')) {
					// 1. Reset semua tombol angka di grup ini jadi putih
					buttons.forEach(function(b) {
						if (!b.hasAttribute('aria-label')) {
							b.className = 'w-9 h-9 rounded-full text-sm font-semibold transition bg-white text-slate-600 border border-slate-200 hover:border-brand hover:text-brand';
						}
					});
					// 2. Set tombol yang diklik jadi biru (aktif)
					btn.className = 'w-9 h-9 rounded-full text-sm font-semibold transition bg-brand text-white shadow-md transform scale-105';
					
					// 3. Kasih feedback Toast (kalau fungsi showToast tersedia)
					if (typeof showToast === 'function') {
						showToast('Memuat halaman ' + btn.innerText + '...', 'success');
					}
				}
			});
		});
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
});