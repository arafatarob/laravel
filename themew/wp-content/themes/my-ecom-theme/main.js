/**
 * Lumina Shop: theme toggle, mobile menu, search panel, header state, cart badge feedback.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;

	function qs(selector, scope) {
		return (scope || doc).querySelector(selector);
	}

	function ready(fn) {
		if (doc.readyState !== 'loading') {
			fn();
		} else {
			doc.addEventListener('DOMContentLoaded', fn);
		}
	}

	ready(function () {
		var header = qs('#site-header');
		var nav = qs('#primary-nav');
		var search = qs('#header-search');
		var menuBtn = qs('.menu-toggle');
		var searchBtn = qs('.search-toggle');
		var themeBtn = qs('.theme-toggle');

		/* Dark / light toggle (initial value is set in <head> to avoid a flash). */
		if (themeBtn) {
			themeBtn.addEventListener('click', function () {
				var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
				root.setAttribute('data-theme', next);
				try {
					window.localStorage.setItem('lumina-theme', next);
				} catch (e) {}
			});
		}

		/* Mobile menu + search panels. */
		function setPanel(panel, button, open) {
			if (!panel || !button) {
				return;
			}
			panel.classList.toggle('is-open', open);
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		function closePanels() {
			setPanel(nav, menuBtn, false);
			setPanel(search, searchBtn, false);
		}

		if (menuBtn && nav) {
			menuBtn.addEventListener('click', function () {
				var open = !nav.classList.contains('is-open');
				closePanels();
				setPanel(nav, menuBtn, open);
			});
		}

		if (searchBtn && search) {
			searchBtn.addEventListener('click', function () {
				var open = !search.classList.contains('is-open');
				closePanels();
				setPanel(search, searchBtn, open);
				if (open) {
					var field = qs('input[type="search"]', search);
					if (field) {
						field.focus();
					}
				}
			});
		}

		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				closePanels();
			}
		});

		doc.addEventListener('click', function (e) {
			if (header && !header.contains(e.target)) {
				closePanels();
			}
		});

		if (nav) {
			nav.addEventListener('click', function (e) {
				if (e.target.closest('a')) {
					closePanels();
				}
			});
		}

		window.addEventListener('resize', function () {
			if (window.innerWidth > 960) {
				closePanels();
			}
		});

		/* Header shadow once the page scrolls. */
		function onScroll() {
			if (header) {
				header.classList.toggle('is-scrolled', window.scrollY > 8);
			}
		}
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });

		/* Cart badge feedback after AJAX add to cart. */
		if (window.jQuery) {
			window.jQuery(doc.body).on('added_to_cart', function () {
				window.setTimeout(function () {
					var badge = qs('.lumina-cart-count');
					if (badge) {
						badge.classList.remove('bump');
						void badge.offsetWidth; // Restart animation.
						badge.classList.add('bump');
					}
				}, 60);
			});
		}
	});
})();