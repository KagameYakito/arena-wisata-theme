document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.getElementById('navToggle');
	var mobile = document.getElementById('navMobile');
	if (toggle && mobile) {
		toggle.addEventListener('click', function () {
			var open = mobile.classList.toggle('hidden') === false;
			toggle.setAttribute('aria-expanded', open);
		});
	}
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target); }
		});
	}, { threshold: 0.15 });
	document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
});

// Filter chips: toggle visual
document.querySelectorAll('.filter-chip').forEach(function (chip) {
	chip.addEventListener('click', function () {
		chip.classList.toggle('ring-2');
		chip.classList.toggle('ring-brand/30');
	});
});