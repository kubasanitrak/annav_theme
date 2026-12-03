(function () {
	'use strict';

	const debounce = function (func, delay) {
		let timer;
		return function () {
			const context = this;
			const args = arguments;
			clearTimeout(timer);
			timer = setTimeout(function () {
				func.apply(context, args);
			}, delay);
		};
	};

	const throttle = (func, limit) => {
		let lastFunc;
		let lastRan;
		return function () {
			const context = this;
			const args = arguments;
			if (!lastRan) {
				func.apply(context, args);
				lastRan = Date.now();
			} else {
				clearTimeout(lastFunc);
				lastFunc = setTimeout(function () {
					if (Date.now() - lastRan >= limit) {
						func.apply(context, args);
						lastRan = Date.now();
					}
				}, limit - (Date.now() - lastRan));
			}
		};
	};

	const wrapper = document.getElementById('wrapper-id');
	const body = document.body;
	const siteHeader = document.getElementById('headerID');
	const menuBtn = document.getElementById('menuBtnID');
	const btnSOS = document.getElementById('btn-sosID');
	const scrollLink = document.getElementById('scrolllinkID');
	const navSwitches = document.querySelectorAll('.nav-switch');
	const preventDefaultLinks = document.querySelectorAll('.prevent-default');
	const observedItems = document.querySelectorAll('.scroll-trigger');

	if (!wrapper) {
		return;
	}

	let scrollDir = 'down';
	let lastScrollTop = 0;
	let scrollDist = 0;
	let winH = 0;
	const scrollMin = 20;
	let forcePause,
		videos = document.querySelectorAll(".inline-video"),
		_bgVideo = document.getElementById('bgvidID');


	function toggleSOS() {
		if (!btnSOS) {
			return;
		}

		const scrollTop = document.scrollingElement.scrollTop;
		scrollDir = scrollTop > lastScrollTop ? 'down' : 'up';
		lastScrollTop = scrollTop;

		if (scrollTop > 120 && scrollDir === 'down') {
			btnSOS.classList.add('scroll-minified');
		}
		if (scrollTop < 100 && scrollDir === 'up') {
			btnSOS.classList.remove('scroll-minified');
		}
	}

	function toggleSiteHeader(hide) {
		if (!siteHeader) {
			return;
		}

		if (hide) {
			siteHeader.classList.add('scrolled-OFF');
		} else {
			siteHeader.classList.remove('scrolled-OFF');
		}

		if (menuBtn) {
			menuBtn.checked = false;
		}
	}

	function setStickyOffsetVariables() {
		const elements = document.querySelectorAll('.faq-item--headline');
		const viewportHeight = window.innerHeight;
		const totalHeight = Array.from(elements).reduce(
			(sum, element) => sum + element.offsetHeight,
			0
		);

		if (totalHeight <= viewportHeight) {
			let previousHeight = 0;
			elements.forEach((element, index) => {
				previousHeight = element.offsetHeight * index;
				element.style.setProperty('--sticky-offset', `${previousHeight}`);
			});
		} else {
			elements.forEach((element) => {
				element.style.setProperty('--sticky-offset', '1');
			});
		}
	}

	function bindPreventDefaults() {
		preventDefaultLinks.forEach((el) => {
			el.addEventListener('click', function (event) {
				event.preventDefault();
			});
		});
	}

	const clipAwaitingImage = new WeakSet();

	function clipImageSettled(img) {
		return img.classList.contains('lazyloaded') && img.complete && img.naturalWidth > 0;
	}

	function ensureClipImageLoading(img) {
		if (img.getAttribute('src') || img.classList.contains('lazyloaded')) {
			return;
		}

		if (img.dataset.srcset) {
			img.setAttribute('srcset', img.dataset.srcset);
		}

		if (img.dataset.src) {
			img.setAttribute('src', img.dataset.src);
		}

		if (img.dataset.sizes === 'auto') {
			const width = img.clientWidth;
			img.setAttribute('sizes', width ? width + 'px' : '100vw');
		}

		img.classList.remove('lazyload');
		img.classList.add('lazyloaded');
	}

	function revealClipWhenReady(target) {
		if (target.classList.contains('inView') || clipAwaitingImage.has(target)) {
			return;
		}

		const imgs = Array.from(
			target.querySelectorAll('.split-cols--item---img_container img')
		);

		if (!imgs.length) {
			target.classList.add('inView');
			return;
		}

		clipAwaitingImage.add(target);
		let remaining = imgs.length;
		let revealed = false;
		const done = function () {
			remaining -= 1;
			if (!revealed && remaining <= 0) {
				revealed = true;
				target.classList.add('inView');
				target.querySelectorAll('.split-cols--item---img_container').forEach(function (box) {
					releaseClip(box, 2200);
				});
			}
		};

		imgs.forEach(function (img) {
			if (clipImageSettled(img)) {
				done();
				return;
			}

			let settled = false;
			const finish = function () {
				if (settled) {
					return;
				}
				settled = true;
				done();
			};

			img.addEventListener('load', finish, { once: true });
			img.addEventListener('error', finish, { once: true });
			ensureClipImageLoading(img);

			if (img.complete) {
				finish();
			}
		});
	}

	function setupIntersectionObserver() {
		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.intersectionRatio > 0.18) {
						if (entry.target.classList.contains('scroll-trigger--clip')) {
							revealClipWhenReady(entry.target);
						} else {
							entry.target.classList.add('inView');
						}
					} /* else {
						entry.target.classList.remove('inView');
					} */
				});
			},
			{
				rootMargin: '-50% 0px -15% 0px',
				threshold: [0, 0.23, 0.5, 0.75, 1],
			}
		);

		observedItems.forEach(function (item) {
			observer.observe(item);
		});
	}

	function addMenuBtnListeners() {
		navSwitches.forEach(function (navSwitch) {
			navSwitch.addEventListener('click', menuBtnChange);
		});

		if (scrollLink) {
			scrollLink.addEventListener('click', function (event) {
				event.preventDefault();
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}
	}

	function menuBtnChange(event) {
		navSwitches.forEach(function (navSwitch) {
			if (navSwitch !== event.target) {
				navSwitch.checked = event.target.checked;
			}
		});
	}

	function addWindowListeners() {
		window.addEventListener(
			'scroll',
			throttle(function () {
				body.classList.remove('firsttime-load');

				const scrollTop = document.scrollingElement.scrollTop;
				scrollDir = scrollTop > lastScrollTop ? 'down' : 'up';

				if (scrollDir === 'up') {
					scrollDist = lastScrollTop - scrollTop;
				}
				lastScrollTop = scrollTop;

				if (
					(scrollDir === 'up' && scrollTop < 150) ||
					(scrollDir === 'up' && scrollDist > scrollMin)
				) {
					toggleSiteHeader(false);
					if (btnSOS) {
						btnSOS.classList.add('scroll-minified');
					}
				} else if (scrollDir === 'down' && scrollTop > 150) {
					toggleSiteHeader(true);
				}

				if (scrollTop > winH * 1.15 && scrollDir === 'down') {
					if(_bgVideo) {
						if(_bgVideo.playing) {
							_bgVideo.pause();
console.log("pausing video");
						}
					}
					if (siteHeader) {
						siteHeader.classList.add('scrolled');
					}

					if (scrollTop >= wrapper.offsetHeight * 0.8) {
						if (btnSOS) {
							btnSOS.classList.remove('scroll-minified');
						}
					} else if (btnSOS) {
						btnSOS.classList.add('scroll-minified');
					}
				} else if (scrollTop < winH * 1.15 && scrollDir === 'up') {
					if (siteHeader) {
						siteHeader.classList.remove('scrolled');
					}
					if(_bgVideo) {
						if(!_bgVideo.playing) _bgVideo.play();
console.log("playing video");
					}
				}
			}, 500)
		);

		window.addEventListener(
			'resize',
			debounce(function () {
				winH = window.innerHeight;
				setStickyOffsetVariables();
			}, 200)
		);
	}

	const isSafari = !!navigator.userAgent.match(/Version\/[\d.]+.*Safari/);
	const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
	const isAndroid = navigator.userAgent.toLowerCase().indexOf('android') > -1;

	if (!isSafari && !isAndroid) {
		wrapper.classList.add('is-desktop');
	}

	function releaseClip(box, delay) {
		let released = false;
		const release = function () {
			if (released) {
				return;
			}
			released = true;
			box.style.clipPath = 'none';
			const hero = box.closest('.section-hero');
			if (hero) {
				hero.classList.add('is-shown');
			}
		};

		box.addEventListener('transitionend', function (event) {
			if (event.propertyName === 'clip-path') {
				release();
			}
		});
		setTimeout(release, delay);
	}

	function revealHeroes() {
		document.querySelectorAll('.section-hero').forEach(function (hero) {
			const box = hero.querySelector('.split-cols--item---img_container');
			if (!box || hero.classList.contains('is-armed')) {
				return;
			}

			const img = box.querySelector('img');
			const start = function () {
				hero.classList.add('is-armed');
				void box.offsetWidth;
				requestAnimationFrame(function () {
					hero.classList.add('is-revealed');
					releaseClip(box, 1300);
				});
			};

			if (img && !(img.complete && img.naturalWidth > 0 && img.offsetHeight > 0)) {
				img.addEventListener('load', function () {
					requestAnimationFrame(start);
				}, { once: true });
				ensureClipImageLoading(img);
				return;
			}

			start();
		});
	}

	function docLoaded() {
		window.removeEventListener('load', docLoaded);

		revealHeroes();

		if (wrapper.classList.contains('loading')) {
			wrapper.classList.remove('loading');
			wrapper.classList.add('loaded');
		}

		if (window.IntersectionObserver) {
			setupIntersectionObserver();
			document.body.classList.add('io-supported');
		}

		winH = window.innerHeight;
		addMenuBtnListeners();
		bindPreventDefaults();
		addWindowListeners();
		setStickyOffsetVariables();
		loadVideoSrc();
	}

	window.addEventListener('load', docLoaded);

/* HELPER FUNCTIONS */
/* INLINE VIDEO RELATED */
	function loadVideoSrc() {
		if(!videos) return;
console.log("video loading");
		videos.forEach((videoItem)=> {
			if(videoItem.dataset.videosrc_portrait) {
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.mp4', 'video/mp4', true);
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.webm', 'video/webm', true);
			}
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.mp4', 'video/mp4', false);
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.webm', 'video/webm', false);
		});
	}

	function addSourceToVideo(element, src, type, portrait) {
		var source = document.createElement('source');
		// LANDSCAPE & PORTRAIT
		source.src = src;
		source.type = type;
		// PORTRAIT ONLY
		if(portrait) {
			source.media = '(max-aspect-ratio: 1 / 1)';
		}
		element.appendChild(source);
	}

	Object.defineProperty(HTMLMediaElement.prototype, "playing", {
		get: function get() {
			return !!(
				this.currentTime > 0 &&
				!this.paused &&
				!this.ended &&
				this.readyState > 2
			);
		}
	});
/* INLINE VIDEO RELATED */

	// create
	let mm = gsap.matchMedia();
	//list as many as you'd like
	// gsap.registerPlugin(scrollTrigger);

	let _headerLogo = document.getElementById('logo_header_ID'),
	_headerRatio = _headerLogo.offsetWidth / _headerLogo.offsetHeight;

	// console.log(_headerRatio);

	// add a media query. When it matches, the associated function will run
	mm.add("(max-width: 800px)", () => {
	 let tl = gsap.timeline({
		 scrollTrigger: {
			 trigger: '.header-trigger',
			 start: 'top top',
			 // end: '30dvh top',
			 // end: () => "+=" + (window.innerHeight * 0.5),
			 end: () => (window.innerHeight * 0.25) + " 10%",
			 scrub: true,
			 // markers: true
		 }
	 });
	 tl
	 	.to('#logo_header_ID .logo', {
			 // scale: .5,
			y: -20,
			duration: 2
		 }, 'start')
		 .to('#logo_header_ID', {
			 // scale: .5,
			height: 100,
			width: 100 * _headerRatio,
			duration: 2
		 }, 'start')
	});

	// later, if we need to revert all the animations/ScrollTriggers...
	// mm.revert();
})();	