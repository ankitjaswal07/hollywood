/**
 * Hollywood Elite — front-end behaviour.
 *
 * Modules: header state, mobile drawer, cascading region → city selects,
 * directory filter panel, profile gallery, lightbox, scroll reveals.
 * No dependencies; progressive enhancement only.
 */
(function () {
	'use strict';

	var body = document.body;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ------------------------------------------------------------------
	 * Header shadow on scroll
	 * ------------------------------------------------------------------ */
	var header = document.querySelector('[data-hee-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* ------------------------------------------------------------------
	 * Mobile drawer
	 * ------------------------------------------------------------------ */
	var burger = document.querySelector('[data-hee-burger]');
	var drawer = document.querySelector('[data-hee-drawer]');
	if (burger && drawer) {
		var toggleDrawer = function (open) {
			body.classList.toggle('is-drawer-open', open);
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			if (open) {
				var first = drawer.querySelector('a');
				if (first) {
					first.focus({ preventScroll: true });
				}
			} else {
				burger.focus({ preventScroll: true });
			}
		};

		burger.addEventListener('click', function () {
			toggleDrawer(!body.classList.contains('is-drawer-open'));
		});

		drawer.addEventListener('click', function (event) {
			if (event.target === drawer) {
				toggleDrawer(false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && body.classList.contains('is-drawer-open')) {
				toggleDrawer(false);
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Cascading region → city selects
	 * ------------------------------------------------------------------ */
	document.querySelectorAll('form').forEach(function (form) {
		var regionSelect = form.querySelector('[data-hee-region-select]');
		var citySelect = form.querySelector('[data-hee-city-select]');
		if (!regionSelect || !citySelect) {
			return;
		}

		var filter = function (keepValue) {
			var region = regionSelect.value;
			Array.prototype.forEach.call(citySelect.options, function (option) {
				if (!option.value) {
					return;
				}
				var optionRegion = option.getAttribute('data-region') || '';
				var matches = !region || optionRegion === region;
				option.hidden = !matches;
				option.disabled = !matches;
				if (!matches && option.selected) {
					option.selected = false;
					if (keepValue) {
						citySelect.value = '';
					}
				}
			});
			var visible = Array.prototype.filter.call(citySelect.options, function (option) {
				return option.value && !option.disabled;
			});
			citySelect.options[0].textContent = region && visible.length === 0
				? citySelect.getAttribute('data-empty-label') || 'No cities in this region'
				: citySelect.getAttribute('data-all-label') || 'All Cities';
		};

		regionSelect.addEventListener('change', function () {
			filter(true);
		});

		if (regionSelect.value) {
			filter(false);
		}
	});

	/* ------------------------------------------------------------------
	 * Directory filters → canonical nested URLs
	 *
	 * Region, city and type each have their own SEO-friendly archive, so a
	 * chosen taxonomy filter navigates there directly and the remaining
	 * filters travel as query arguments.
	 * ------------------------------------------------------------------ */
	document.querySelectorAll('[data-hee-filters-form]').forEach(function (form) {
		form.addEventListener('submit', function () {
			var city = form.querySelector('[data-hee-city-select]');
			var region = form.querySelector('[data-hee-region-select]');
			var type = form.querySelector('[name="hee_type"]');

			var target = null;
			[city, region, type].forEach(function (select) {
				if (target || !select || !select.value) {
					return;
				}
				var option = select.options[select.selectedIndex];
				if (option && option.getAttribute('data-url')) {
					target = option.getAttribute('data-url');
				}
			});

			if (target) {
				form.setAttribute('action', target);
				[city, region, type].forEach(function (select) {
					if (select) {
						select.disabled = true;
					}
				});
			}
		});
	});

	/* ------------------------------------------------------------------
	 * Directory mobile filters
	 * ------------------------------------------------------------------ */
	var filters = document.querySelector('[data-hee-filters]');
	if (filters) {
		var filterToggle = filters.querySelector('[data-hee-filters-toggle]');
		if (filterToggle) {
			filterToggle.addEventListener('click', function () {
				var open = filters.classList.toggle('is-open');
				filterToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
	}

	/* ------------------------------------------------------------------
	 * Profile gallery
	 * ------------------------------------------------------------------ */
	var gallery = document.querySelector('[data-hee-gallery]');
	if (gallery) {
		var stage = gallery.querySelector('[data-hee-gallery-stage]');
		var thumbs = Array.prototype.slice.call(gallery.querySelectorAll('[data-hee-gallery-thumb]'));
		var zoomBtn = gallery.querySelector('[data-hee-gallery-zoom]');
		var prevBtn = gallery.querySelector('[data-hee-gallery-prev]');
		var nextBtn = gallery.querySelector('[data-hee-gallery-next]');
		var current = 0;
		var zoomUrl = stage ? stage.getAttribute('data-zoom') : '';

		var show = function (index) {
			if (!stage || !thumbs.length) {
				return;
			}
			current = (index + thumbs.length) % thumbs.length;
			var thumb = thumbs[current];
			gallery.querySelector('.hee-gallery__main').classList.add('is-switching');
			var preload = new Image();
			preload.onload = function () {
				stage.src = thumb.getAttribute('data-full');
				zoomUrl = thumb.getAttribute('data-zoom') || thumb.getAttribute('data-full');
				gallery.querySelector('.hee-gallery__main').classList.remove('is-switching');
			};
			preload.src = thumb.getAttribute('data-full');

			thumbs.forEach(function (item, i) {
				item.classList.toggle('is-active', i === current);
				item.setAttribute('aria-current', i === current ? 'true' : 'false');
			});
		};

		thumbs.forEach(function (thumb, index) {
			thumb.addEventListener('click', function () {
				show(index);
			});
		});

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				show(current - 1);
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				show(current + 1);
			});
		}

		gallery.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowLeft') {
				show(current - 1);
			}
			if (event.key === 'ArrowRight') {
				show(current + 1);
			}
		});

		/* Swipe support */
		var touchX = null;
		gallery.addEventListener('touchstart', function (event) {
			touchX = event.changedTouches[0].clientX;
		}, { passive: true });
		gallery.addEventListener('touchend', function (event) {
			if (touchX === null) {
				return;
			}
			var delta = event.changedTouches[0].clientX - touchX;
			if (Math.abs(delta) > 45) {
				show(delta < 0 ? current + 1 : current - 1);
			}
			touchX = null;
		}, { passive: true });

		/* Lightbox */
		if (zoomBtn && stage) {
			var lightbox = document.createElement('div');
			lightbox.className = 'hee-lightbox';
			lightbox.setAttribute('role', 'dialog');
			lightbox.setAttribute('aria-modal', 'true');
			lightbox.setAttribute('aria-label', 'Profile photo');
			lightbox.innerHTML = '<button type="button" class="hee-lightbox__close" aria-label="Close">✕</button><img alt="">';
			document.body.appendChild(lightbox);

			var lbImg = lightbox.querySelector('img');
			var closeBtn = lightbox.querySelector('.hee-lightbox__close');
			var lastFocus = null;

			var closeLightbox = function () {
				lightbox.classList.remove('is-open');
				body.classList.remove('is-lightbox-open');
				if (lastFocus) {
					lastFocus.focus({ preventScroll: true });
				}
			};

			zoomBtn.addEventListener('click', function () {
				lastFocus = zoomBtn;
				lbImg.src = zoomUrl || stage.src;
				lbImg.alt = stage.alt || '';
				lightbox.classList.add('is-open');
				body.classList.add('is-lightbox-open');
				closeBtn.focus({ preventScroll: true });
			});

			closeBtn.addEventListener('click', closeLightbox);
			lightbox.addEventListener('click', function (event) {
				if (event.target === lightbox) {
					closeLightbox();
				}
			});
			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && lightbox.classList.contains('is-open')) {
					closeLightbox();
				}
			});
		}
	}

	/* ------------------------------------------------------------------
	 * Scroll reveals (opt-in via .hee-reveal)
	 * ------------------------------------------------------------------ */
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var targets = document.querySelectorAll(
			'.hee-section-head, .hee-card--profile, .hee-card--city, .hee-card--type, ' +
			'.hee-card--review, .hee-card--package, .hee-card--post, .hee-premium-note'
		);

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

		targets.forEach(function (target) {
			target.classList.add('hee-reveal');
			observer.observe(target);
		});
	}

	/* ------------------------------------------------------------------
	 * Stagger card reveals inside a grid
	 * ------------------------------------------------------------------ */
	document.querySelectorAll('.hee-grid').forEach(function (grid) {
		Array.prototype.forEach.call(grid.children, function (child, i) {
			child.style.setProperty('--stagger', (i % 4) * 70 + 'ms');
		});
	});
})();
