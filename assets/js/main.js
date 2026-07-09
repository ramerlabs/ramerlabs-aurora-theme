(function () {
	'use strict';

	var THEME_KEY = 'rl-theme';
	var root = document.documentElement;
	var toggle = document.getElementById('rl-theme-toggle');
	var navToggle = document.getElementById('rl-nav-toggle');
	var nav = document.getElementById('rl-nav');
	var header = document.getElementById('rl-header');

	function getTheme() {
		return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}

	function updateToggleLabel(theme) {
		if (!toggle) {
			return;
		}

		var isDark = theme === 'dark';
		toggle.setAttribute(
			'aria-label',
			isDark ? 'Switch to light mode' : 'Switch to dark mode'
		);
		toggle.setAttribute('title', isDark ? 'Light mode' : 'Dark mode');
	}

	function setTheme(theme) {
		if (theme === 'dark') {
			root.setAttribute('data-theme', 'dark');
		} else {
			root.removeAttribute('data-theme');
		}

		try {
			localStorage.setItem(THEME_KEY, theme);
		} catch (e) {}

		updateToggleLabel(theme);
	}

	if (toggle) {
		updateToggleLabel(getTheme());

		toggle.addEventListener('click', function () {
			setTheme(getTheme() === 'light' ? 'dark' : 'light');
		});
	}

	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('is-open');
			navToggle.classList.toggle('is-active', isOpen);
			navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				nav.classList.remove('is-open');
				navToggle.classList.remove('is-active');
				navToggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	if (header) {
		window.addEventListener('scroll', function () {
			if (window.pageYOffset > 80) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		}, { passive: true });
	}
})();
