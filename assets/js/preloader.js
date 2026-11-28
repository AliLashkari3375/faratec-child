/* FARATEC Child — preloader animation. Copyright (c) 2026 Ali Lashkari. All Rights Reserved. */
(function () {
	'use strict';

	var root = document.documentElement;
	var pre = document.querySelector('.fc-preloader');
	if (!pre || !root.classList.contains('fc-pre')) { return; }

	var cfg = window.FC_PRE || { once: true, min: 1800 };
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var started = Date.now();
	var finished = false;

	function finish() {
		if (finished) { return; }
		finished = true;
		root.classList.remove('fc-pre');
		try { if (cfg.once) { sessionStorage.setItem('fc_preloaded', '1'); } } catch (e) {}
	}

	/* Resolve when the page has loaded, but never wait longer than 6 s */
	var loaded = new Promise(function (resolve) {
		if (document.readyState === 'complete') { resolve(); return; }
		window.addEventListener('load', resolve, { once: true });
		setTimeout(resolve, 6000);
	});

	if (!window.gsap || reduce) {
		/* Simple fallback: fade out when loaded */
		loaded.then(function () {
			pre.style.transition = 'opacity .4s ease';
			pre.style.opacity = '0';
			setTimeout(finish, 450);
		});
		return;
	}

	var paths = pre.querySelectorAll('.fc-logo__paths path');
	var logo = pre.querySelector('.fc-logo');
	var tiles = pre.querySelectorAll('.fc-tile');

	gsap.set(paths, { strokeDashoffset: 1 });

	/* 1) Stroke draw-on, letter by letter */
	var intro = gsap.timeline();
	intro.to(paths, {
		strokeDashoffset: 0,
		duration: 0.9,
		ease: 'power2.inOut',
		stagger: 0.12
	});

	/* 2) Exit: wait for minimum time + page load, then open the curtain from the center outward */
	function exit() {
		var out = gsap.timeline({ onComplete: finish });
		out.to(logo, { opacity: 0, scale: 0.92, duration: 0.35, ease: 'power2.in' });
		out.to(tiles, {
			scaleY: 0,
			duration: 0.7,
			ease: 'power3.inOut',
			stagger: { grid: [2, 9], from: 'center', amount: 0.6 }
		}, '-=0.1');
	}

	Promise.all([
		loaded,
		new Promise(function (resolve) {
			intro.eventCallback('onComplete', function () {
				var wait = Math.max(0, cfg.min - (Date.now() - started));
				setTimeout(resolve, wait);
			});
		})
	]).then(exit);
})();
