/**
 * Agrinexus colour-mode toggle.
 *
 * The small inline bootstrap in inc/dark-mode.php applies the initial theme
 * before paint. This file only handles the accessible toggle and persistence.
 *
 * @package Agrinexus
 */

(function () {
	'use strict';

	var root = document.documentElement;
	var key = 'agx-theme';
	var toggle = document.querySelector('.agx-theme-toggle');
	var systemQuery = window.matchMedia('(prefers-color-scheme: dark)');

	if (!toggle) {
		return;
	}

	function storedTheme() {
		try {
			var value = window.localStorage.getItem(key);
			return value === 'dark' || value === 'light' ? value : null;
		} catch (error) {
			return null;
		}
	}

	function applyTheme(theme, persist) {
		var isDark = theme === 'dark';
		var label = isDark ? 'Switch to light mode' : 'Switch to dark mode';

		root.setAttribute('data-theme', theme);
		toggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
		toggle.setAttribute('aria-label', label);
		toggle.setAttribute('title', label);

		var hiddenLabel = toggle.querySelector('.screen-reader-text');
		if (hiddenLabel) {
			hiddenLabel.textContent = label;
		}

		if (persist) {
			try {
				window.localStorage.setItem(key, theme);
			} catch (error) {
				/* Storage can be unavailable in private browsing; the visual state still works. */
			}
		}
	}

	toggle.addEventListener('click', function () {
		applyTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark', true);
	});

	/* Follow the OS preference only until the visitor makes an explicit choice. */
	if (systemQuery.addEventListener) {
		systemQuery.addEventListener('change', function (event) {
			if (!storedTheme()) {
				applyTheme(event.matches ? 'dark' : 'light', false);
			}
		});
	}

	applyTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light', false);
})();
