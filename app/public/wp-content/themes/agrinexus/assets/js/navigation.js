/**
 * Agrinexus navigation behaviour.
 *
 * Three jobs, all progressive enhancement — the site is fully navigable with
 * JavaScript disabled, because the mobile panel is only hidden once this file
 * confirms it can open it:
 *
 *   1. Mobile menu toggle (aria-expanded, scroll lock, Escape to close).
 *   2. Submenu accordions on mobile, hover/focus on desktop.
 *   3. Sticky header shadow once the page has scrolled.
 *
 * @package Agrinexus
 */

(function () {
	'use strict';

	var config = window.agrinexusNav || {};
	var breakpoint = config.mobileBreakpoint || 1024;
	var labels = config.labels || {};
	var openLabel = labels.openMenu || 'Open menu';
	var closeLabel = labels.closeMenu || 'Close menu';

	var header = document.querySelector('.agx-header');
	var toggle = document.querySelector('.agx-nav-toggle');

	if (!header || !toggle) {
		return;
	}

	var nav = header.querySelector('.agx-nav');
	var parentItems = Array.prototype.slice.call(
		header.querySelectorAll('.agx-menu__item--parent')
	);

	/* ---- Mobile menu ---------------------------------------------------- */

	function isMobile() {
		return window.innerWidth < breakpoint;
	}

	function setMenu(open) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		toggle.setAttribute('aria-label', open ? closeLabel : openLabel);
		header.classList.toggle('is-open', open);
		document.body.classList.toggle('agx-nav-locked', open);

		if (!open) {
			closeAllSubmenus();
		}
	}

	function menuIsOpen() {
		return toggle.getAttribute('aria-expanded') === 'true';
	}

	toggle.addEventListener('click', function () {
		setMenu(!menuIsOpen());
	});

	/* Escape closes the mobile panel and returns focus to the toggle. */
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && menuIsOpen()) {
			setMenu(false);
			toggle.focus();
		}
	});

	/* Clicking a link inside the panel navigates, so close it first. */
	if (nav) {
		nav.addEventListener('click', function (event) {
			var link = event.target.closest('a');

			if (link && isMobile() && !link.closest('.agx-submenu-toggle')) {
				/* Only close for real navigation, not for the submenu toggle. */
				if (link.getAttribute('href') && link.getAttribute('href') !== '#') {
					setMenu(false);
				}
			}
		});
	}

	/* ---- Submenus ------------------------------------------------------- */

	function closeAllSubmenus(except) {
		parentItems.forEach(function (item) {
			if (item === except) {
				return;
			}

			var button = item.querySelector('.agx-submenu-toggle');
			var submenu = item.querySelector('.agx-submenu');

			if (button) {
				button.setAttribute('aria-expanded', 'false');
			}

			if (submenu) {
				submenu.hidden = true;
			}
		});
	}

	parentItems.forEach(function (item) {
		var button = item.querySelector('.agx-submenu-toggle');
		var submenu = item.querySelector('.agx-submenu');

		if (!button || !submenu) {
			return;
		}

		/*
		 * On mobile the submenu starts collapsed. On desktop the CSS handles
		 * visibility via hover/focus, so the hidden attribute must be off or it
		 * would win over the stylesheet.
		 */
		submenu.hidden = isMobile();

		button.addEventListener('click', function () {
			var expanded = button.getAttribute('aria-expanded') === 'true';

			if (expanded) {
				button.setAttribute('aria-expanded', 'false');
				submenu.hidden = true;
				return;
			}

			closeAllSubmenus(item);
			button.setAttribute('aria-expanded', 'true');
			submenu.hidden = false;
		});

		/*
		 * Keyboard support on desktop: focusing out of the last link in a
		 * submenu collapses it, so the panel does not stay open behind the
		 * user while they tab through the rest of the page.
		 */
		item.addEventListener('focusout', function (event) {
			if (isMobile()) {
				return;
			}

			if (!item.contains(event.relatedTarget)) {
				var btn = item.querySelector('.agx-submenu-toggle');
				if (btn) {
					btn.setAttribute('aria-expanded', 'false');
				}
			}
		});
	});

	/* ---- Resize handling ------------------------------------------------ */

	var resizeTimer = null;

	window.addEventListener('resize', function () {
		window.clearTimeout(resizeTimer);
		resizeTimer = window.setTimeout(function () {
			if (!isMobile()) {
				/* Leaving mobile: reset panel state and un-hide submenus. */
				if (menuIsOpen()) {
					setMenu(false);
				}

				parentItems.forEach(function (item) {
					var submenu = item.querySelector('.agx-submenu');
					if (submenu) {
						submenu.hidden = false;
					}
				});
			} else {
				closeAllSubmenus();
			}
		}, 150);
	});

	/* ---- Sticky header shadow ------------------------------------------- */

	var scrollThreshold = 12;
	var ticking = false;

	function onScroll() {
		if (ticking) {
			return;
		}

		ticking = true;

		window.requestAnimationFrame(function () {
			header.classList.toggle('is-scrolled', window.scrollY > scrollThreshold);
			ticking = false;
		});
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
})();
