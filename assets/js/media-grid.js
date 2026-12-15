/**
 * Media grid – blocks/block-media-grid
 *
 * Grid ⇄ expanded state with GSAP Flip. CSS (_10-media-grid.scss) holds both
 * end states; this file toggles the classes and lets Flip animate between.
 *
 * - Grid thumbnail click  → expand (others hide, detail links appear)
 * - Expanded image click  → native link to the article
 * - "Všechna média" / Esc → back to grid
 *
 * Without GSAP/Flip (or JS) the thumbnails stay plain links to the articles.
 * Loaded only on pages with the block (block.json "viewScript").
 */
(function () {
	'use strict';

	if (typeof window.gsap === 'undefined' || typeof window.Flip === 'undefined') {
		return;
	}

	gsap.registerPlugin(Flip);

	const DURATION = 0.9;
	const EASE = 'power3.inOut';
	const IMG_TIMEOUT = 300;
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	function duration() {
		return reduceMotion.matches ? 0 : DURATION;
	}

	// Scroll in step with Flip. Flip measures in page coordinates, so moving
	// the scroll during the animation keeps the motion continuous on screen
	// (an instant jump would make the item leap first).
	// behavior 'instant' overrides html { scroll-behavior: smooth }.
	function scrollWithFlip(top) {
		const pos = { y: window.scrollY };
		top = Math.max(0, top);
		if (Math.abs(pos.y - top) < 1) {
			return null;
		}
		return gsap.to(pos, {
			y: top,
			duration: duration(),
			ease: EASE,
			onUpdate: function () {
				window.scrollTo({ top: pos.y, behavior: 'instant' });
			},
		});
	}

	const probes = new WeakMap();

	// Load + decode the image at its expanded `sizes` in the background
	// (started on hover/focus, so it's usually ready by the click).
	function warmFull(img) {
		if (!img || !img.dataset.sizesFull) {
			return Promise.resolve();
		}
		if (!probes.has(img)) {
			const probe = new Image();
			probe.decoding = 'async';
			probe.sizes = img.dataset.sizesFull;
			probe.srcset = img.srcset;
			probe.src = img.src;
			probes.set(img, probe.decode().catch(function () {}));
		}
		return probes.get(img);
	}

	// Switch the image to its expanded `sizes`. Waits briefly for the sharp
	// file; if it's slower, the expand starts anyway – the browser keeps
	// showing the thumbnail until the larger candidate has loaded.
	function preloadFull(img) {
		if (!img || !img.dataset.sizesFull || img.sizes === img.dataset.sizesFull) {
			return Promise.resolve();
		}

		const timeout = new Promise(function (resolve) {
			setTimeout(resolve, IMG_TIMEOUT);
		});

		return Promise.race([warmFull(img), timeout]).then(function () {
			img.loading = 'eager';
			img.sizes = img.dataset.sizesFull;
		});
	}

	function initGrid(grid) {
		const items = Array.from(grid.querySelectorAll('.media-grid--item'));
		const imgBoxes = items.map(function (item) {
			return item.querySelector('.media-grid--img');
		}).filter(Boolean);
		const flipTargets = items.concat(imgBoxes);

		let active = null;
		let busy = false;
		let scrollBefore = 0;

		function parts(item) {
			return {
				trigger: item.querySelector('.media-grid--trigger'),
				detail: item.querySelector('.media-grid--detail'),
				close: item.querySelector('.media-grid--close'),
				img: item.querySelector('.media-grid--img img'),
			};
		}

		// Top of the grid in page coordinates, below the fixed site header
		// (it slides back in on scroll up); extra room from scroll-margin-top
		// in _10-media-grid.scss.
		function gridTop() {
			const header = document.getElementById('headerID');
			let offset = parseFloat(getComputedStyle(grid).scrollMarginTop) || 0;
			if (header && /fixed|sticky/.test(getComputedStyle(header).position)) {
				offset += header.offsetHeight;
			}
			return grid.getBoundingClientRect().top + window.scrollY - offset;
		}

		function flip(state, vars) {
			grid.classList.add('is-flipping');
			return Flip.from(state, Object.assign({
				duration: duration(),
				ease: EASE,
				nested: true,
				onComplete: function () {
					grid.classList.remove('is-flipping');
					grid.style.minHeight = '';
					busy = false;
				},
			}, vars));
		}

		function open(item) {
			if (busy || active) {
				return;
			}
			busy = true;

			const p = parts(item);

			preloadFull(p.img).then(function () {
				// Freeze the scroll reveal of already revealed items, so the
				// display:none → block toggle doesn't replay it on close.
				items.forEach(function (el) {
					if (el.classList.contains('inView')) {
						el.classList.add('is-revealed');
					}
				});

				scrollBefore = window.scrollY;
				const state = Flip.getState(flipTargets);

				// Hold the grid height while flipping: the page would otherwise
				// shrink at once and the browser would clamp the scroll position.
				grid.style.minHeight = grid.offsetHeight + 'px';

				active = item;
				grid.classList.add('is-expanded');
				item.classList.add('is-active');
				p.detail.hidden = false;
				p.trigger.setAttribute('aria-expanded', 'true');

				// The page gets much shorter – bring the grid top into view.
				const top = gridTop();
				if (window.scrollY > top) {
					scrollWithFlip(top);
				}

				gsap.set(p.detail, { autoAlpha: 0, y: 12 });

				flip(state, {
					onLeave: function (els) {
						return gsap.to(els, {
							opacity: 0,
							duration: duration() * 0.35,
							ease: 'power1.out',
						});
					},
				});

				gsap.to(p.detail, {
					autoAlpha: 1,
					y: 0,
					duration: duration() * 0.6,
					delay: duration() * 0.7,
					ease: 'power2.out',
					clearProps: 'opacity,visibility,transform',
				});

				if (p.close) {
					p.close.focus({ preventScroll: true });
				}

				document.addEventListener('keydown', onKeydown);
			});
		}

		function close() {
			if (busy || !active) {
				return;
			}
			busy = true;

			const item = active;
			const p = parts(item);

			document.removeEventListener('keydown', onKeydown);

			gsap.to(p.detail, {
				autoAlpha: 0,
				duration: duration() * 0.15,
				ease: 'power1.in',
				onComplete: function () {
					const state = Flip.getState(flipTargets);

					active = null;
					grid.classList.remove('is-expanded');
					item.classList.remove('is-active');
					p.detail.hidden = true;
					gsap.set(p.detail, { clearProps: 'opacity,visibility' });
					p.trigger.setAttribute('aria-expanded', 'false');

					// Back to where the visitor was before opening.
					scrollWithFlip(scrollBefore);

					flip(state, {
						onEnter: function (els) {
							// Fits inside the Flip duration, so close takes as long as open.
							return gsap.fromTo(els, { opacity: 0 }, {
								opacity: 1,
								duration: duration() * 0.4,
								delay: duration() * 0.35,
								stagger: reduceMotion.matches ? 0 : { amount: duration() * 0.2 },
								ease: 'power1.out',
								clearProps: 'opacity',
							});
						},
					});

					p.trigger.focus({ preventScroll: true });
				},
			});
		}

		function onKeydown(event) {
			if (event.key === 'Escape') {
				close();
			}
		}

		items.forEach(function (item) {
			const p = parts(item);
			if (!p.trigger) {
				return;
			}

			p.trigger.addEventListener('click', function (event) {
				// Expanded: the large image is the article link (button: no-op).
				if (item === active) {
					return;
				}
				// Let modified clicks open the article in a new tab/window.
				if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
					return;
				}
				event.preventDefault();
				open(item);
			});

			if (p.close) {
				p.close.addEventListener('click', close);
			}

			// Intent to open → start fetching the large image.
			['pointerenter', 'focus'].forEach(function (type) {
				p.trigger.addEventListener(type, function () {
					warmFull(p.img);
				}, { once: true });
			});
		});
	}

	document.querySelectorAll('[data-media-grid]').forEach(initGrid);
})();
