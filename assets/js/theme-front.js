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

	if (!wrapper) {
		return;
	}

	let scrollDir = 'down';
	let lastScrollTop = 0;
	let scrollDist = 0;
	let winH = 0;
	const scrollMin = 20;
	let forcePause,
		videos = document.querySelectorAll(".inline-video");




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

	

	function bindPreventDefaults() {
		preventDefaultLinks.forEach((el) => {
			el.addEventListener('click', function (event) {
				event.preventDefault();
			});
		});
	}

	const CLIP_MEDIA = '.split-cols--item---img_container img, .split-cols--item---img_container video[poster]';
	const CLIP_IMG_TIMEOUT = 3000;

	// Resolve once every clip image (or video poster) is decoded (or failed), so the reveal never
	// plays over an empty box. The timeout covers images that never load,
	// e.g. a lazy image inside a display:none parent.
	function clipImagesReady(target) {
		if (!target.matches('.scroll-trigger--clip, .section-hero')) {
			return Promise.resolve();
		}

		const media = target.querySelectorAll(CLIP_MEDIA);
		if (!media.length) {
			return Promise.resolve();
		}

		const decoded = Promise.all(
			Array.from(media, function (item) {
				let img = item;
				if (item.poster) {
					img = new Image();
					img.src = item.poster;
				}
				return img.decode().catch(function () {});
			})
		);
		const timeout = new Promise(function (resolve) {
			setTimeout(resolve, CLIP_IMG_TIMEOUT);
		});

		return Promise.race([decoded, timeout]);
	}

	function reveal(target) {
		clipImagesReady(target).then(function () {
			target.classList.add('inView');
		});
	}

	const REVEAL_ITEMS = '.scroll-trigger, .section-hero';

	// One observer, two jobs (viewport minus the bottom 15%):
	// - reveal: one-shot, the first time an item enters the viewport
	// - videos: play while their parent is in view, pause when it leaves.
	//   The parent is observed, not the video – the site header video is
	//   position: fixed, so it never leaves the viewport itself.
	function setupIntersectionObserver() {
		const items = new Set(document.querySelectorAll(REVEAL_ITEMS));
		const videosByParent = new Map();

		videos.forEach(function (video) {
			const parent = video.parentElement;
			if (!videosByParent.has(parent)) {
				videosByParent.set(parent, []);
			}
			videosByParent.get(parent).push(video);
			items.add(parent);
		});

		if (!('IntersectionObserver' in window)) {
			document.querySelectorAll(REVEAL_ITEMS).forEach(reveal);
			videos.forEach(function (video) {
				setVideoInView(video, true);
			});
			return;
		}

		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					const target = entry.target;
					const parentVideos = videosByParent.get(target);

					if (parentVideos) {
						parentVideos.forEach(function (video) {
							setVideoInView(video, entry.isIntersecting);
						});
					}

					if (!entry.isIntersecting) {
						return;
					}
					// Video parents stay observed for play/pause.
					if (!parentVideos) {
						observer.unobserve(target);
					}
					if (target.matches(REVEAL_ITEMS) && !target.classList.contains('inView')) {
						reveal(target);
					}
				});
			},
			{ rootMargin: '0px 0px -15% 0px' }
		);

		items.forEach(function (item) {
			observer.observe(item);
		});
	}

	const videosInView = new Set();
	let videoSrcLoaded = false;

	function setVideoInView(video, inView) {
		if (inView) {
			videosInView.add(video);
		} else {
			videosInView.delete(video);
		}
		updateVideoPlayback(video);
	}

	// Before window load there is no source yet; loadVideoSrc() calls this again.
	function updateVideoPlayback(video) {
		if (!videoSrcLoaded) {
			return;
		}
		if (videosInView.has(video)) {
			// Rejected when paused before it starts, or when autoplay is blocked
			// (e.g. iOS low power mode) – the poster stays visible.
// console.log("PLAYING video");
			video.play().catch(function () {});
		} else {
// console.log("pausing video");
			video.pause();
		}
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
				}
			}, 500)
		);

		window.addEventListener(
			'resize',
			debounce(function () {
				winH = window.innerHeight;
			}, 200)
		);
	}

	const isSafari = !!navigator.userAgent.match(/Version\/[\d.]+.*Safari/);
	const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
	const isAndroid = navigator.userAgent.toLowerCase().indexOf('android') > -1;

	if (!isSafari && !isAndroid) {
		wrapper.classList.add('is-desktop');
	}

	function docLoaded() {
		window.removeEventListener('load', docLoaded);

		if (wrapper.classList.contains('loading')) {
			wrapper.classList.remove('loading');
			wrapper.classList.add('loaded');
		}

		winH = window.innerHeight;
		addMenuBtnListeners();
		bindPreventDefaults();
		addWindowListeners();
		loadVideoSrc();
	}

	// Reveals start right away (this script is in the footer, the DOM is parsed);
	// they wait per section for their own images, not for the whole page.
	setupIntersectionObserver();
	document.body.classList.add('io-supported');

	window.addEventListener('load', docLoaded);

/* HELPER FUNCTIONS */
/* INLINE VIDEO RELATED */
	function loadVideoSrc() {
		if(!videos) return;
// console.log("video loading");
		videos.forEach((videoItem)=> {
			if(videoItem.dataset.videosrc_portrait) {
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.mp4', 'video/mp4', true);
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.webm', 'video/webm', true);
			}
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.mp4', 'video/mp4', false);
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.webm', 'video/webm', false);
		});
		// Videos have preload="none": the file is fetched on the first play().
		videoSrcLoaded = true;
		videos.forEach(updateVideoPlayback);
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