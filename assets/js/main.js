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
	// Form validation (stub - akan diupgrade Sprint 4)
	var form = document.getElementById('daftar-form');
	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var valid = true;
			form.querySelectorAll('[required]').forEach(function (input) {
				if (!input.value.trim()) {
					input.classList.add('border-red-500');
					valid = false;
				} else {
					input.classList.remove('border-red-500');
				}
			});
			if (valid) {
				alert('Pendaftaran berhasil! Kami akan menghubungi Anda.');
				form.reset();
			} else {
				alert('Mohon lengkapi semua field yang wajib diisi.');
			}
		});
	}
});