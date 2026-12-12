/**
 * Agrinexus motion enhancements.
 *
 * Lightweight progressive enhancement:
 *   - Builds a keyword ribbon from the existing editable expertise headings.
 *   - Reveals content cards as they enter the viewport.
 *   - Counts existing impact figures up without changing their final value.
 *
 * No content is stored here. Reduced-motion users keep the static experience.
 *
 * @package Agrinexus
 */

(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var heroCueFrame = null;

	function onReady(callback) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', callback);
			return;
		}

		callback();
	}

	/**
	 * Put the desktop scroll cue on the same horizontal line as the hero CTAs,
	 * while leaving it pinned to the right corner. On narrow screens the CTAs
	 * span the column, so the CSS bottom-corner position is retained.
	 */
	function alignHeroScrollCue() {
		var hero = document.querySelector('.home .agx-hero');
		var actions = hero ? hero.querySelector('.agx-hero__actions') : null;
		var cue = hero ? hero.querySelector('.agx-hero__scroll') : null;
		var ring = cue ? cue.querySelector('.agx-hero__scroll-ring') : null;

		if (!hero || !actions || !cue || !ring) {
			return;
		}

		if (window.innerWidth <= 620) {
			cue.style.removeProperty('top');
			cue.style.removeProperty('bottom');
			return;
		}

		var heroRect = hero.getBoundingClientRect();
		var actionsRect = actions.getBoundingClientRect();
		var cueRect = cue.getBoundingClientRect();
		var ringRect = ring.getBoundingClientRect();
		var actionsCenter = actionsRect.top + actionsRect.height / 2;
		var ringCenter = ringRect.top + ringRect.height / 2;
		var currentTop = cueRect.top - heroRect.top;
		var top = currentTop + (actionsCenter - ringCenter);

		top = Math.max(14, Math.min(top, hero.clientHeight - cue.offsetHeight - 14));
		cue.style.top = Math.round(top) + 'px';
		cue.style.bottom = 'auto';
	}

	function scheduleHeroScrollCue() {
		if (heroCueFrame) {
			return;
		}

		heroCueFrame = window.requestAnimationFrame(function () {
			heroCueFrame = null;
			alignHeroScrollCue();
		});
	}

	/**
	 * Build a decorative ribbon from the editable expertise card headings.
	 * The source headings remain the single source of truth.
	 */
	function buildKeywordRibbon() {
		var hero = document.querySelector('.agx-hero');
		var headings = document.querySelectorAll('.agx-focus-tile h3');
		var titles = [];

		if (!hero || headings.length < 2) {
			return;
		}

		Array.prototype.forEach.call(headings, function (heading) {
			var title = heading.textContent.replace(/\s+/g, ' ').trim();

			if (title) {
				titles.push(title);
			}
		});

		if (titles.length < 2) {
			return;
		}

		var ribbon = document.createElement('div');
		var track = document.createElement('div');
		var groupOne = document.createElement('div');
		var groupTwo = document.createElement('div');

		ribbon.className = 'agx-marquee';
		ribbon.setAttribute('aria-hidden', 'true');
		track.className = 'agx-marquee__track';
		groupOne.className = 'agx-marquee__group';
		groupTwo.className = 'agx-marquee__group';

		function fillGroup(group) {
			titles.forEach(function (title) {
				var item = document.createElement('span');
				var dot = document.createElement('span');

				item.className = 'agx-marquee__item';
				item.textContent = title;
				dot.className = 'agx-marquee__dot';
				dot.textContent = '✦';
				group.appendChild(item);
				group.appendChild(dot);
			});
		}

		fillGroup(groupOne);
		fillGroup(groupTwo);
		track.appendChild(groupOne);
		track.appendChild(groupTwo);
		ribbon.appendChild(track);
		hero.insertAdjacentElement('afterend', ribbon);
	}

	/**
	 * Reveal cards and section headings when they enter the viewport.
	 */
	function initReveals() {
		if (!('IntersectionObserver' in window)) {
			return;
		}

		var selectors = [
			'.agx-section-head',
			'.agx-home-intro',
			'.agx-home-section',
			'.agx-about-intro',
			'.agx-about-story',
			'.agx-about-section',
			'.agx-metric',
			'.agx-contact-form',
			'.agx-consultation-form',
			'.agx-focus-tile',
			'.agx-project-card',
			'.agx-knowledge-card',
			'.agx-service-detail',
			'.agx-expertise',
			'.agx-founder-bento__card',
			'.agx-impact-metric',
			'.agx-network-list li',
			'.agx-value',
			'.agx-vm-card',
			'.wp-block-group.agx-services-index__item',
			'.agx-contact-route',
			'.agx-reach-card',
			'.agx-network-capability',
			'.agx-network-intro',
			'.agx-network-intro p',
			'.agx-capabilities',
			'.agx-innovation',
			'.agx-capability-list li',
			'.agx-innovation-list li',
			'.agx-approach__step',
			'.agx-steps',
			'.agx-steps li',
			'.agx-home-projects',
			'.agx-projects-intro',
			'.agx-projects-intro p',
			'.agx-network-section',
			'.agx-partner-tags li',
			'.agx-advisory',
			'.agx-advisory-card'
		];

		var elements = [];

		selectors.forEach(function (selector) {
			Array.prototype.forEach.call(document.querySelectorAll(selector), function (element) {
				if (elements.indexOf(element) === -1) {
					elements.push(element);
				}
			});
		});

		if (!elements.length) {
			return;
		}

		document.documentElement.classList.add('agx-motion-ready');

		elements.forEach(function (element) {
			var siblings;
			var index = 0;

			element.classList.add('agx-reveal');

			if (element.parentElement) {
				siblings = Array.prototype.filter.call(element.parentElement.children, function (child) {
					return child.classList.contains('agx-reveal');
				});
				index = siblings.indexOf(element);
			}

			if (index > 0) {
				element.style.setProperty('--agx-reveal-delay', Math.min(index * 55, 220) + 'ms');
			}
		});

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}

					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				});
			},
			{
				rootMargin: '0px 0px -7% 0px',
				threshold: 0.07
			}
		);

		elements.forEach(function (element) {
			observer.observe(element);
		});

		/* Safety net for unusual embedded/browser contexts that pause observers. */
		window.setTimeout(function () {
			elements.forEach(function (element) {
				if (!element.classList.contains('is-visible')) {
					element.classList.add('is-visible');
				}
			});
		}, 5000);
	}

	/**
	 * Count existing statistics up to their original values.
	 */
	function initCounters() {
		if (!('IntersectionObserver' in window)) {
			return;
		}

		var selector = [
			'.agx-impact-metric__value',
			'.agx-metric__value',
			'.agx-network-capability__value',
			'.agx-reach-card__value'
		].join(',');

		var counters = Array.prototype.slice.call(document.querySelectorAll(selector)).filter(function (element) {
			return element.textContent.trim().match(/^[^\d]*[\d,]+/);
		});

		if (!counters.length) {
			return;
		}

		function formatNumber(value) {
			return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
		}

		function countUp(element) {
			var original = element.textContent.trim();
			var match = original.match(/^([^\d]*)([\d,]+)(.*)$/);
			var prefix;
			var target;
			var suffix;
			var started = null;
			var duration = 1250;

			if (!match) {
				return;
			}

			prefix = match[1];
			target = parseInt(match[2].replace(/,/g, ''), 10);
			suffix = match[3];

			if (!isFinite(target) || target < 1) {
				return;
			}

			element.classList.add('agx-counting');

			function frame(timestamp) {
				var progress;
				var eased;
				var current;

				if (started === null) {
					started = timestamp;
				}

				progress = Math.min((timestamp - started) / duration, 1);
				eased = 1 - Math.pow(1 - progress, 3);
				current = Math.round(target * eased);

				element.textContent = prefix + formatNumber(current) + suffix;

				if (progress < 1) {
					window.requestAnimationFrame(frame);
					return;
				}

				element.textContent = original;
				element.classList.remove('agx-counting');
				element.classList.add('agx-counted');
			}

			window.requestAnimationFrame(frame);

			/*
			 * rAF can be throttled in a background tab or interrupted during a
			 * screenshot. Guarantee the exact original figure is restored.
			 */
			window.setTimeout(function () {
				if (element.classList.contains('agx-counting')) {
					element.textContent = original;
					element.classList.remove('agx-counting');
					element.classList.add('agx-counted');
				}
			}, duration + 220);
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}

					countUp(entry.target);
					observer.unobserve(entry.target);
				});
			},
			{ threshold: 0.55 }
		);

		counters.forEach(function (counter) {
			observer.observe(counter);
		});
	}

	onReady(function () {
		buildKeywordRibbon();
		alignHeroScrollCue();

		window.addEventListener('resize', scheduleHeroScrollCue);
		window.addEventListener('load', scheduleHeroScrollCue);
		window.setTimeout(scheduleHeroScrollCue, 700);
		window.setTimeout(scheduleHeroScrollCue, 1400);

		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(scheduleHeroScrollCue);
		}

		if (reduceMotion) {
			return;
		}

		initReveals();
		initCounters();
	});
})();
