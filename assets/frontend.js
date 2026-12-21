(function () {
	'use strict';

	var opts = window.weelloowOpts || {};

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	function cookie(name) {
		var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
		return m ? decodeURIComponent(m[1]) : '';
	}

	ready(function () {
		/* Header shrink, sliding bar close-on-scroll, back-to-top threshold (phase 5). */
		var hd = opts.header || {};
		var hdr = document.querySelector('header.wp-block-template-part');
		if (hdr && hd.headerShrink) {
			var at = hd.headerShrinkAt || 60;
			var shrink = function () { hdr.classList.toggle('is-shrunk', (window.pageYOffset || document.documentElement.scrollTop) > at); };
			window.addEventListener('scroll', shrink, { passive: true });
			shrink();
		}

		/* sticky-logo v1: mark the header while it is stuck, so Logo > Sticky Header Logo can swap in. */
		var lg = opts.logo || {};
		if (hdr && lg.stickyLogo) {
			var stuck = function () {
				var pos = window.getComputedStyle(hdr).position;
				var on = pos === 'sticky' || pos === '-webkit-sticky' || pos === 'fixed';
				hdr.classList.toggle('is-stuck', on && (window.pageYOffset || document.documentElement.scrollTop) > 0);
			};
			window.addEventListener('scroll', stuck, { passive: true });
			window.addEventListener('resize', stuck);
			stuck();
		}

		var slOpt = opts.sliding || {};
		if (slOpt.closeOnScroll) {
			window.addEventListener('scroll', function () {
				document.querySelectorAll('[data-weelloow-sliding].is-open').forEach(function (b) {
					b.classList.remove('is-open');
					var t = b.querySelector('.weelloow-sliding__toggle');
					if (t) { t.setAttribute('aria-expanded', 'false'); }
				});
			}, { passive: true });
		}

		/* Sliding bar. */
		document.querySelectorAll('[data-weelloow-sliding]').forEach(function (bar) {
			var btn = bar.querySelector('.weelloow-sliding__toggle');
			if (!btn) { return; }
			btn.addEventListener('click', function () {
				var open = bar.classList.toggle('is-open');
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			/* slidingbar-avada v1: close button, Esc key and the "Main Menu Icon" toggle style. */
			var close = bar.querySelector('.weelloow-sliding__close');
			if (close) { close.addEventListener('click', function () { if (bar.classList.contains('is-open')) { btn.click(); } }); }
			document.addEventListener('keydown', function (e) {
				if ((e.key === 'Escape' || e.key === 'Esc') && bar.classList.contains('is-open')) { btn.click(); }
			});
			if (bar.classList.contains('weelloow-sliding--t-menu')) {
				var nav = document.querySelector('header .wee-nav-menu, header .wp-block-navigation, header nav');
				if (!nav || !nav.parentNode) {
					bar.classList.remove('weelloow-sliding--t-menu');
					bar.classList.add('weelloow-sliding--t-circle');
				} else {
					var mt = document.createElement('button');
					mt.type = 'button';
					mt.className = 'weelloow-sliding__menu-toggle';
					mt.setAttribute('aria-controls', 'weelloow-sliding-panel');
					mt.setAttribute('aria-expanded', bar.classList.contains('is-open') ? 'true' : 'false');
					mt.setAttribute('aria-label', (btn.textContent || '').trim() || 'Sliding Bar');
					mt.innerHTML = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';
					var list = nav.querySelector('ul');
					if (list) { var li = document.createElement('li'); li.className = 'menu-item weelloow-sliding__menu-item'; li.appendChild(mt); list.appendChild(li); }
					else { nav.parentNode.insertBefore(mt, nav.nextSibling); }
					mt.addEventListener('click', function () { btn.click(); });
					btn.addEventListener('click', function () { mt.setAttribute('aria-expanded', bar.classList.contains('is-open') ? 'true' : 'false'); });
				}
			}
		});

		/* Back to top: Extras > ToTop (patch 285). */

		/* Extras: smooth scroll class and reading progress bar. */
		var ex = opts.extras || {};
		if (ex.smooth) { document.documentElement.classList.add('weelloow-smooth'); }
		if (ex.progress) {
			var bar = document.createElement('div');
			bar.className = 'weelloow-progress';
			document.body.appendChild(bar);
			var upd = function () {
				var h = document.documentElement.scrollHeight - window.innerHeight;
				bar.style.width = (h > 0 ? Math.min(100, (window.pageYOffset / h) * 100) : 0) + '%';
			};
			window.addEventListener('scroll', upd, { passive: true });
			upd();
		}

		/* Cookie banner: assets/privacy.js (patch 283). */

		/* Extras: block right-click on images. */
		if (ex.noRightClick) {
			document.addEventListener('contextmenu', function (e) {
				if (e.target && e.target.tagName === 'IMG') { e.preventDefault(); }
			});
		}

		/* Performance: prefetch a page when its link is hovered. */
		var pf = opts.performance || {};
		if (pf.prefetch) {
			var seen = {};
			document.addEventListener('mouseover', function (e) {
				var a = e.target.closest && e.target.closest('a[href]');
				if (!a || a.origin !== location.origin || seen[a.href] || a.hash || a.target === '_blank') { return; }
				seen[a.href] = 1;
				var l = document.createElement('link');
				l.rel = 'prefetch';
				l.href = a.href;
				document.head.appendChild(l);
			}, { passive: true });
		}

		/* Sliders. */
		document.querySelectorAll('.weelloow-slider').forEach(function (el) {
			var track = el.querySelector('.weelloow-slider__track');
			var slides = el.querySelectorAll('.weelloow-slider__slide');
			var dots = el.querySelectorAll('.weelloow-slider__dot');
			var fade = el.classList.contains('weelloow-slider--fade');
			var smooth = document.body.classList.contains('weelloow-slider-smooth') && !el.classList.contains('weelloow-slider--elastic');
			var n = slides.length;
			var i = 0;
			var timer = null;
			if (n < 2) { return; }

			function go(to) {
				i = (to + n) % n;
				if (!fade) { track.style.transform = 'translateX(-' + (i * 100) + '%)'; }
				slides.forEach(function (s, k) { s.classList.toggle('is-active', k === i); });
				dots.forEach(function (d, k) { d.classList.toggle('is-active', k === i); });
				if (smooth) { track.style.height = slides[i].offsetHeight + 'px'; }
			}

			function play() {
				var ms = parseInt(el.getAttribute('data-interval'), 10) || 0;
				if (el.getAttribute('data-autoplay') !== '1' || !ms) { return; }
				stop();
				timer = setInterval(function () { go(i + 1); }, ms);
			}

			function stop() { if (timer) { clearInterval(timer); timer = null; } }

			var prev = el.querySelector('.weelloow-slider__arrow--prev');
			var next = el.querySelector('.weelloow-slider__arrow--next');
			if (prev) { prev.addEventListener('click', function () { go(i - 1); play(); }); }
			if (next) { next.addEventListener('click', function () { go(i + 1); play(); }); }
			dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); play(); }); });
			if (el.getAttribute('data-pause') === '1') {
				el.addEventListener('mouseenter', stop);
				el.addEventListener('mouseleave', play);
			}
			go(0);
			if (smooth) { el.querySelectorAll('img').forEach(function (im) { if (!im.complete) { im.addEventListener('load', function () { go(i); }); } }); }
			play();
		});

		/* Lightbox. (lightbox v2) */
		var lb = opts.lightbox;
		if (lb && lb.selector && !lb.v3) {
			var sel = lb.selector + (lb.featured ? ',.wp-block-post-featured-image img' : '');
			var box = document.createElement('div');
			box.className = 'weelloow-lb weelloow-lb--' + (lb.transition || 'fade');
			box.hidden = true;
			box.setAttribute('role', 'dialog');
			box.setAttribute('aria-modal', 'true');
			box.innerHTML = '<div class="weelloow-lb__bar"><span class="weelloow-lb__count"></span></div>' +
				'<button type="button" class="weelloow-lb__close" aria-label="Close">&times;</button>' +
				'<button type="button" class="weelloow-lb__prev" aria-label="Previous">&#8249;</button>' +
				'<img alt=""><div class="weelloow-lb__video" hidden></div><div class="weelloow-lb__caption"></div>' +
				'<button type="button" class="weelloow-lb__next" aria-label="Next">&#8250;</button>' +
				'<div class="weelloow-lb__thumbs"></div><div class="weelloow-lb__progress"><i></i></div>';
			document.body.appendChild(box);
			box.style.setProperty('--weelloow-lb-opacity', lb.opacity);
			var big = box.querySelector('img');
			var vid = box.querySelector('.weelloow-lb__video');
			var cap = box.querySelector('.weelloow-lb__caption');
			var bar = box.querySelector('.weelloow-lb__bar');
			var count = box.querySelector('.weelloow-lb__count');
			var thumbs = box.querySelector('.weelloow-lb__thumbs');
			var prog = box.querySelector('.weelloow-lb__progress');
			var items = [];
			var at = 0;
			var opener = null;
			var timer = 0;
			var idle = 0;
			var dl = null;

			var btn = function (cls, label, text) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = cls;
				b.setAttribute('aria-label', label);
				b.innerHTML = text;
				bar.appendChild(b);
				return b;
			};
			var bFull = lb.fullscreen ? btn('weelloow-lb__full', 'Full screen', '&#x26F6;') : null;
			if (lb.download) {
				dl = document.createElement('a');
				dl.className = 'weelloow-lb__download';
				dl.setAttribute('aria-label', 'Download');
				dl.setAttribute('download', '');
				dl.innerHTML = '&#8681;';
				bar.appendChild(dl);
			}
			var bShare = lb.share ? btn('weelloow-lb__share', 'Share', '&#8599;') : null;
			count.hidden = !lb.counter;
			if (!lb.thumbs) { thumbs.hidden = true; }
			prog.hidden = !(lb.autoplay && lb.progress);

			var stop = function () { clearTimeout(timer); prog.classList.remove('is-running'); };
			var play = function () {
				stop();
				if (!lb.autoplay || items.length < 2) { return; }
				var ms = lb.autoplayMs || 4000;
				prog.style.setProperty('--lb-ms', ms + 'ms');
				void prog.offsetWidth;
				prog.classList.add('is-running');
				timer = setTimeout(function () { show(at + 1); }, ms);
			};
			var embed = function (it) {
				vid.innerHTML = '';
				var node;
				if (it.kind === 'file') {
					node = document.createElement('video');
					node.controls = true;
					node.autoplay = !!lb.vidAuto;
					node.src = it.src;
				} else {
					node = document.createElement('iframe');
					node.allow = 'autoplay; fullscreen; picture-in-picture';
					node.setAttribute('allowfullscreen', '');
					node.src = it.src + (lb.vidAuto ? (it.src.indexOf('?') < 0 ? '?' : '&') + 'autoplay=1' : '');
				}
				vid.appendChild(node);
			};
			var show = function (k) {
				if (lb.noLoop) { k = Math.max(0, Math.min(items.length - 1, k)); } else { k = (k + items.length) % items.length; }
				at = k;
				var it = items[at];
				var isVid = it.kind !== 'img';
				big.hidden = isVid;
				vid.hidden = !isVid;
				box.classList.remove('is-in');
				if (isVid) {
					embed(it);
				} else {
					vid.innerHTML = '';
					big.src = it.src;
					big.alt = it.alt;
					void box.offsetWidth;
					box.classList.add('is-in');
				}
				cap.textContent = '';
				if (lb.capTitle && it.title) { var s = document.createElement('strong'); s.textContent = it.title; cap.appendChild(s); cap.appendChild(document.createElement('br')); }
				if (lb.caption) { cap.appendChild(document.createTextNode(it.alt || '')); }
				count.textContent = (at + 1) + ' / ' + items.length;
				if (dl) { dl.href = it.src; dl.hidden = isVid; }
				Array.prototype.forEach.call(thumbs.children, function (t, n) { t.classList.toggle('is-active', n === at); });
				if (lb.deeplink && window.history && history.replaceState) { history.replaceState(null, '', '#lb-' + (at + 1)); }
				box.querySelector('.weelloow-lb__prev').disabled = !!lb.noLoop && at === 0;
				box.querySelector('.weelloow-lb__next').disabled = !!lb.noLoop && at === items.length - 1;
				play();
			};
			var wake = function () {
				box.classList.remove('is-idle');
				if (lb.autohide) { clearTimeout(idle); idle = setTimeout(function () { box.classList.add('is-idle'); }, lb.autohideMs || 3000); }
			};
			var close = function () {
				stop();
				clearTimeout(idle);
				box.hidden = true;
				big.removeAttribute('src');
				vid.innerHTML = '';
				document.removeEventListener('keydown', keys);
				var fs = document.fullscreenElement || document.webkitFullscreenElement;
				if (fs) { (document.exitFullscreen || document.webkitExitFullscreen).call(document); }
				if (lb.deeplink && window.history && history.replaceState && /^#lb-/.test(location.hash)) { history.replaceState(null, '', location.pathname + location.search); }
				if (opener && opener.focus) { try { opener.focus(); } catch (e) { void e; } }
			};
			var keys = function (e) {
				if (e.key === 'Escape') { close(); }
				if (lb.group && e.key === 'ArrowLeft') { show(at - 1); }
				if (lb.group && e.key === 'ArrowRight') { show(at + 1); }
			};
			var open = function (list, k, from) {
				items = list;
				opener = from || null;
				thumbs.innerHTML = '';
				if (lb.thumbs && items.length > 1) {
					items.forEach(function (it, n) {
						var t = document.createElement('button');
						t.type = 'button';
						t.setAttribute('aria-label', 'Image ' + (n + 1));
						if (it.kind === 'img') { var ti = document.createElement('img'); ti.src = it.thumb; ti.alt = ''; t.appendChild(ti); } else { t.textContent = '▶'; }
						t.addEventListener('click', function () { show(n); });
						thumbs.appendChild(t);
					});
				}
				thumbs.hidden = !(lb.thumbs && items.length > 1);
				box.classList.toggle('has-thumbs', !thumbs.hidden);
				box.hidden = false;
				var multi = items.length > 1;
				box.querySelector('.weelloow-lb__prev').hidden = box.querySelector('.weelloow-lb__next').hidden = !multi;
				show(k);
				wake();
				document.addEventListener('keydown', keys);
				box.querySelector('.weelloow-lb__close').focus();
			};
			var imgItem = function (im) {
				var a = im.closest('a');
				var full = im.getAttribute('data-full') || (a && /\.(jpe?g|png|gif|webp|avif|svg)(\?|$)/i.test(a.href) ? a.href : '') || im.currentSrc || im.src;
				return { kind: 'img', src: full, thumb: im.currentSrc || im.src, alt: im.alt || '', title: im.title || (a && a.title) || '', el: im };
			};
			var vidItem = function (a) {
				var h = a.href;
				var m;
				if ((m = h.match(/(?:youtube\.com\/watch\?(?:.*&)?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{6,15})/))) { return { kind: 'frame', src: 'https://www.youtube-nocookie.com/embed/' + m[1], alt: a.textContent.trim(), title: a.title || '', el: a }; }
				if ((m = h.match(/vimeo\.com\/(?:video\/)?(\d+)/))) { return { kind: 'frame', src: 'https://player.vimeo.com/video/' + m[1], alt: a.textContent.trim(), title: a.title || '', el: a }; }
				if (/\.(mp4|webm|ogv)(\?|$)/i.test(h)) { return { kind: 'file', src: h, alt: a.textContent.trim(), title: a.title || '', el: a }; }
				return null;
			};
			var allImages = function () { return Array.prototype.slice.call(document.querySelectorAll(sel)).filter(function (x) { return x.tagName === 'IMG'; }); };

			document.addEventListener('click', function (e) {
				if (lb.video) {
					var va = e.target.closest('.wp-block-post-content a,.entry-content a');
					var vi = va ? vidItem(va) : null;
					if (vi) { e.preventDefault(); open([vi], 0, va); return; }
				}
				var img = e.target.closest(sel);
				if (!img || img.tagName !== 'IMG') { return; }
				var link = img.closest('a');
				if (link && !/\.(jpe?g|png|gif|webp|avif|svg)(\?|$)/i.test(link.href)) { return; }
				e.preventDefault();
				var imgs = lb.group ? allImages() : [img];
				open(imgs.map(imgItem), Math.max(0, imgs.indexOf(img)), img);
			});
			box.addEventListener('click', function (e) {
				if (e.target.closest('.weelloow-lb__close') || (lb.overlayClose && e.target === box)) { close(); }
				if (e.target.closest('.weelloow-lb__prev')) { show(at - 1); }
				if (e.target.closest('.weelloow-lb__next')) { show(at + 1); }
				if (bFull && e.target.closest('.weelloow-lb__full')) {
					var on = document.fullscreenElement || document.webkitFullscreenElement;
					if (on) { (document.exitFullscreen || document.webkitExitFullscreen).call(document); } else { var req = box.requestFullscreen || box.webkitRequestFullscreen; if (req) { req.call(box); } }
				}
				if (bShare && e.target.closest('.weelloow-lb__share')) {
					var u = items[at].src;
					if (navigator.share) { navigator.share({ url: u }).catch(function () { return 0; }); } else if (navigator.clipboard) { navigator.clipboard.writeText(u); }
				}
			});
			box.addEventListener('mousemove', wake);
			box.addEventListener('touchstart', wake, { passive: true });
			if (lb.wheel) {
				var wheelAt = 0;
				box.addEventListener('wheel', function (e) {
					e.preventDefault();
					var now = Date.now();
					if (now - wheelAt < 450 || Math.abs(e.deltaY) < 4) { return; }
					wheelAt = now;
					show(at + (e.deltaY > 0 ? 1 : -1));
				}, { passive: false });
			}
			var tx = 0;
			var ty = 0;
			box.addEventListener('touchstart', function (e) { tx = e.touches[0].clientX; ty = e.touches[0].clientY; }, { passive: true });
			box.addEventListener('touchend', function (e) {
				var t = e.changedTouches[0];
				var dx = t.clientX - tx;
				var dy = t.clientY - ty;
				if (lb.swipeClose && Math.abs(dy) > 90 && Math.abs(dy) > Math.abs(dx)) { close(); return; }
				if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) { show(at + (dx < 0 ? 1 : -1)); }
			}, { passive: true });

			if (lb.deeplink) {
				var hm = /^#lb-(\d+)$/.exec(location.hash);
				if (hm) {
					var all = allImages();
					var n0 = parseInt(hm[1], 10) - 1;
					if (all.length && n0 >= 0 && n0 < all.length) { open(all.map(imgItem), n0, null); }
				}
			}
		}

		/* avada parity: phase B */
		(function () {
			var sec = body_section();
			function body_section() {
				var b = document.body.classList;
				if (b.contains('search')) { return 'search'; }
				if (b.contains('post-type-archive-weelloow_portfolio')) { return 'portfolio'; }
				if (b.contains('blog') || b.contains('archive')) { return 'blog'; }
				return '';
			}
			var o = sec ? (opts[sec] || {}) : {};
			var type = o.pageType || 'numbers';
			var list = document.querySelector('.wp-block-post-template');
			var nav = document.querySelector('.wp-block-query-pagination');
			if ((type === 'loadmore' || type === 'infinite') && list && nav) {
				var nextLink = function () { var a = nav.querySelector('a.wp-block-query-pagination-next'); return a ? a.href : ''; };
				var busy = false;
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'weelloow-loadmore';
				btn.textContent = o.loadText || 'Load more';
				nav.style.display = 'none';
				nav.parentNode.insertBefore(btn, nav.nextSibling);
				var load = function () {
					var url = nextLink();
					if (busy || !url) { btn.hidden = !url; return; }
					busy = true;
					btn.classList.add('is-loading');
					fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(function (html) {
						var doc = new DOMParser().parseFromString(html, 'text/html');
						var items = doc.querySelectorAll('.wp-block-post-template > li');
						Array.prototype.forEach.call(items, function (li) { list.appendChild(document.importNode(li, true)); });
						var newNav = doc.querySelector('.wp-block-query-pagination');
						nav.innerHTML = newNav ? newNav.innerHTML : '';
						btn.hidden = !nextLink();
					}).catch(function () { btn.hidden = true; }).then(function () { busy = false; btn.classList.remove('is-loading'); });
				};
				btn.addEventListener('click', load);
				if (type === 'infinite') {
					btn.hidden = true;
					if ('IntersectionObserver' in window) {
						var sentinel = document.createElement('div');
						sentinel.className = 'weelloow-sentinel';
						btn.parentNode.insertBefore(sentinel, btn);
						var io = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { load(); } }, { rootMargin: '300px' });
						io.observe(sentinel);
					} else {
						btn.hidden = false;
					}
				}
			}

			/* Live search. */
			var so = opts.search || {};
			if (so.liveSearch && so.restUrl) {
				var min = parseInt(so.liveMin, 10) || 3;
				document.querySelectorAll('.wp-block-search__input,.weelloow-search-form input[type=search]').forEach(function (input) {
					var box = document.createElement('ul');
					box.className = 'weelloow-live';
					box.hidden = true;
					box.style.maxHeight = (parseInt(so.liveHeight, 10) || 320) + 'px';
					input.parentNode.style.position = 'relative';
					input.parentNode.appendChild(box);
					var timer = 0;
					input.addEventListener('input', function () {
						clearTimeout(timer);
						var q = input.value.trim();
						if (q.length < min) { box.hidden = true; return; }
						timer = setTimeout(function () {
							var u = so.liveRest ? so.liveRest + (so.liveRest.indexOf('?') < 0 ? '?' : '&') + 's=' + encodeURIComponent(q) : so.restUrl + 'wp/v2/search?per_page=8&_embed=1&search=' + encodeURIComponent(q);
							fetch(u, { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (rows) {
								box.innerHTML = '';
								(Array.isArray(rows) ? rows : []).forEach(function (row) {
									var li = document.createElement('li');
									var a = document.createElement('a');
									a.href = row.url;
									if (so.liveImage && row.thumb) {
										var im = document.createElement('img');
										im.src = row.thumb; im.alt = ''; im.className = 'weelloow-live__thumb';
										a.appendChild(im);
									}
									var tx = document.createElement('span');
									tx.className = 'weelloow-live__title';
									tx.textContent = row.title;
									a.appendChild(tx);
									if (so.liveType && row.type) {
										var ty = document.createElement('span');
										ty.className = 'weelloow-live__type';
										ty.textContent = row.type;
										a.appendChild(ty);
									}
									li.appendChild(a);
									box.appendChild(li);
								});
								box.hidden = !box.children.length;
							}).catch(function () { box.hidden = true; });
						}, 250);
					});
					document.addEventListener('click', function (e) { if (!box.contains(e.target) && e.target !== input) { box.hidden = true; } });
				});
			}
		})();

		/* avada parity: forms (patch 281) */
		(function () {
			var fo = opts.forms || {};
			document.querySelectorAll('.weelloow-form-view[data-url]').forEach(function (el) {
				fetch(el.getAttribute('data-url'), { method: 'POST', credentials: 'same-origin' }).catch(function () {});
			});
			if (fo.dateLang) {
				document.querySelectorAll('input[type=date],input[type=time],input[type=datetime-local]').forEach(function (el) {
					if (!el.getAttribute('lang')) { el.setAttribute('lang', fo.dateLang); }
				});
			}
			if (fo.badge === 'inline') {
				var spot = document.querySelector('.weelloow-rc-badge');
				if (spot) {
					var tries = 0;
					var move = setInterval(function () {
						var b = document.querySelector('.grecaptcha-badge');
						if (b && b.parentNode) { spot.appendChild(b.parentNode.classList && b.parentNode !== document.body ? b.parentNode : b); clearInterval(move); }
						if (++tries > 40) { clearInterval(move); }
					}, 250);
				}
			}
		})();

		/* smooth scrolling (patch 342): wheel easing; no library. */
		(function () {
			var lo = opts.layout || {};
			if (!lo.smoothScroll || window.parent !== window) { return; }
			var mq = function (q) { return window.matchMedia && window.matchMedia(q).matches; };
			if (mq('(prefers-reduced-motion: reduce)') || mq('(hover: none)') || /wee-editor|wp-admin/.test(document.body.className)) { return; }
			var ease = Math.min(0.3, Math.max(0.04, parseFloat(lo.smoothEase) || 0.1));
			var root = document.documentElement;
			var target = window.pageYOffset, cur = target, raf = 0;
			root.style.scrollBehavior = 'auto';
			var max = function () { return Math.max(0, root.scrollHeight - window.innerHeight); };
			var scrollable = function (el, dy) {
				for (; el && el !== document.body && el !== root; el = el.parentElement) {
					var s = window.getComputedStyle(el);
					if (/(auto|scroll)/.test(s.overflowY) && el.scrollHeight > el.clientHeight + 1) {
						if ((dy < 0 && el.scrollTop > 0) || (dy > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 1)) { return true; }
					}
				}
				return false;
			};
			var tick = function () {
				cur += (target - cur) * ease;
				if (Math.abs(target - cur) < 0.5) { cur = target; raf = 0; window.scrollTo(0, cur); return; }
				window.scrollTo(0, cur);
				raf = window.requestAnimationFrame(tick);
			};
			window.addEventListener('wheel', function (e) {
				if (e.ctrlKey || e.defaultPrevented || e.deltaY === 0 || Math.abs(e.deltaX) > Math.abs(e.deltaY) || scrollable(e.target, e.deltaY)) { return; }
				e.preventDefault();
				var dy = e.deltaMode === 1 ? e.deltaY * 32 : (e.deltaMode === 2 ? e.deltaY * window.innerHeight : e.deltaY);
				target = Math.min(max(), Math.max(0, (raf ? target : window.pageYOffset) + dy));
				if (!raf) { cur = window.pageYOffset; raf = window.requestAnimationFrame(tick); }
			}, { passive: false });
			window.addEventListener('scroll', function () { if (!raf) { target = cur = window.pageYOffset; } }, { passive: true });
		})();

		/* avada parity: extras (patch 285) - ToTop, related carousel, rollover zoom, views and visitors. */
		(function () {
			var ex = opts.extras || {};
			var tt = document.querySelector('.weelloow-totop');
			if (tt) {
				var at = parseInt(ex.topAt, 10) || 300;
				var lastY = window.pageYOffset || 0;
				var ring = tt.querySelector('.weelloow-totop__ring circle');
				var onScroll = function () {
					var y = window.pageYOffset || document.documentElement.scrollTop;
					var down = y > lastY;
					if (y < at) { tt.hidden = true; } else if (ex.topDown) { if (down) { tt.hidden = false; } else if (y < lastY - 4) { tt.hidden = true; } } else { tt.hidden = false; }
					lastY = y;
					if (ring) {
						var max = document.documentElement.scrollHeight - window.innerHeight;
						ring.style.strokeDashoffset = String(100 - (max > 0 ? Math.min(100, (y / max) * 100) : 0));
					}
				};
				window.addEventListener('scroll', onScroll, { passive: true });
				tt.addEventListener('click', function () {
					var instant = ex.topInstant || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
					window.scrollTo({ top: 0, behavior: instant ? 'auto' : 'smooth' });
				});
				onScroll();
			}
			document.querySelectorAll('.weelloow-rel[data-rel]').forEach(function (rel) {
				var cfg = {};
				try { cfg = JSON.parse(rel.getAttribute('data-rel')) || {}; } catch (e) { cfg = {}; }
				var track = rel.querySelector('.weelloow-rel__track');
				if (!track) { return; }
				var stepBy = function (dir) {
					var item = track.querySelector('.weelloow-rel__item');
					if (!item) { return; }
					var w = item.getBoundingClientRect().width + (parseFloat(getComputedStyle(track).columnGap) || 0);
					var vis = Math.max(1, Math.round(track.clientWidth / w));
					var n = cfg.step > 0 ? cfg.step : vis;
					var end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
					if (dir > 0 && end) { track.scrollTo({ left: 0, behavior: 'smooth' }); return; }
					if (dir < 0 && track.scrollLeft <= 2) { track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' }); return; }
					track.scrollBy({ left: dir * n * w, behavior: 'smooth' });
				};
				var prev = rel.querySelector('.weelloow-rel__prev');
				var next = rel.querySelector('.weelloow-rel__next');
				if (prev) { prev.addEventListener('click', function () { stepBy(-1); }); }
				if (next) { next.addEventListener('click', function () { stepBy(1); }); }
				var timer = null;
				var play = function () { if (cfg.autoplay && !timer) { timer = setInterval(function () { stepBy(1); }, Math.max(1000, cfg.speed || 2500)); } };
				var stop = function () { clearInterval(timer); timer = null; };
				rel.addEventListener('mouseenter', stop);
				rel.addEventListener('mouseleave', play);
				rel.addEventListener('focusin', stop);
				if (!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) { play(); }
				if (cfg.drag) {
					var down = false, sx = 0, sl = 0, moved = false;
					track.addEventListener('mousedown', function (e) { down = true; moved = false; sx = e.pageX; sl = track.scrollLeft; track.classList.add('is-dragging'); e.preventDefault(); });
					window.addEventListener('mousemove', function (e) { if (!down) { return; } var dx = e.pageX - sx; if (Math.abs(dx) > 3) { moved = true; } track.scrollLeft = sl - dx; });
					window.addEventListener('mouseup', function () { if (down) { down = false; track.classList.remove('is-dragging'); } });
					track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); moved = false; } }, true);
				}
			});
			document.addEventListener('click', function (e) {
				var z = e.target.closest && e.target.closest('[data-weelloow-zoom]');
				if (!z) { return; }
				var img = z.closest('.weelloow-ro') && z.closest('.weelloow-ro').querySelector('img');
				if (img && typeof window.weelloowLightboxOpen === 'function') { e.preventDefault(); window.weelloowLightboxOpen(img); }
			});
			var pv = ex.pv;
			if (pv && pv.url) {
				var send = function (doView) {
					var fd = new FormData();
					fd.append('action', 'weelloow_pv');
					fd.append('post', pv.post);
					fd.append('_ajax_nonce', pv.nonce);
					fd.append('do', doView ? 'view' : 'visitors');
					fetch(pv.url, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
						if (j && j.success && j.data && j.data.visitors) {
							document.querySelectorAll('.weelloow-visitors__count').forEach(function (c) { c.textContent = j.data.visitors; });
						}
					}).catch(function () {});
				};
				send(!!pv.view);
				if (pv.live) { setInterval(function () { if (!document.hidden) { send(false); } }, Math.max(15, pv.interval || 60) * 1000); }
			}
		})();

		/* avada parity: performance (patch 287) - lazy images / iframes and video facades. */
		(function () {
			var lazy = document.querySelectorAll('.weelloow-lazy[data-src]');
			var load = function (el) {
				if (el.getAttribute('data-srcset')) { el.setAttribute('srcset', el.getAttribute('data-srcset')); }
				if (el.getAttribute('data-sizes')) { el.setAttribute('sizes', el.getAttribute('data-sizes')); }
				el.setAttribute('src', el.getAttribute('data-src'));
				el.removeAttribute('data-src');
				el.classList.add('is-loaded');
			};
			if (lazy.length) {
				if ('IntersectionObserver' in window) {
					var io = new IntersectionObserver(function (entries) {
						entries.forEach(function (en) { if (en.isIntersecting) { io.unobserve(en.target); load(en.target); } });
					}, { rootMargin: '300px' });
					lazy.forEach(function (el) { io.observe(el); });
				} else { lazy.forEach(load); }
			}
			document.addEventListener('click', function (e) {
				var f = e.target.closest && e.target.closest('.weelloow-facade');
				if (!f) { return; }
				var ifr = document.createElement('iframe');
				ifr.src = f.getAttribute('data-src');
				ifr.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture; fullscreen');
				ifr.setAttribute('allowfullscreen', '');
				f.innerHTML = '';
				f.appendChild(ifr);
				f.classList.add('is-playing');
			});
		})();

		/* avada parity: phase C */
		(function () {
			var ex = opts.extras || {};
			if (ex.ptBar || ex.ptOut) {
				var go = function (e) {
					var a = e.target.closest('a[href]');
					if (!a || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || a.target === '_blank' || a.hasAttribute('download')) { return; }
					var u;
					try { u = new URL(a.href, location.href); } catch (err) { return; }
					if (u.origin !== location.origin || (u.pathname === location.pathname && u.search === location.search && u.hash)) { return; }
					if (ex.ptOut) { document.documentElement.classList.add('weelloow-leaving'); }
					if (ex.ptBar && !document.querySelector('.weelloow-ptbar')) {
						var b = document.createElement('div');
						b.className = 'weelloow-ptbar';
						document.body.appendChild(b);
					}
				};
				document.addEventListener('click', go);
				window.addEventListener('pageshow', function (e) {
					if (e.persisted) {
						document.documentElement.classList.remove('weelloow-leaving');
						var old = document.querySelector('.weelloow-ptbar');
						if (old) { old.remove(); }
					}
				});
			}
		})();

		/* avada parity: phase D - embed placeholders: assets/privacy.js (patch 283). */

		/* avada parity: phase D2 */
		document.addEventListener('click', function (e) {
			var m = e.target.closest('.weelloow-map');
			if (m) { m.classList.add('is-active'); }
		});
	});
})();
/* avada-copy-link v1: Social Sharing > Copy Link. */
(function () {
	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a[data-weelloow-copy]') : null;
		if (!a) { return; }
		e.preventDefault();
		var url = a.getAttribute('data-weelloow-copy');
		var done = function () { a.classList.add('is-copied'); a.setAttribute('aria-label', 'Copied'); setTimeout(function () { a.classList.remove('is-copied'); a.setAttribute('aria-label', 'Copy Link'); }, 1500); };
		if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy', url); }); } else { window.prompt('Copy', url); }
	});
})();
