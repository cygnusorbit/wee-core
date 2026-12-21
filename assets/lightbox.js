/**
 * WeellooW lightbox v3 (patch 279): Avada 7.17 lightbox options.
 * Needs window.weelloowOpts.lightbox (Parity\Lightbox::js). No dependencies.
 */
(function () {
	'use strict';

	var lb = (window.weelloowOpts || {}).lightbox;
	if (!lb || !lb.v3 || !lb.selector || (document.body && document.body.classList.contains('wee-canvas-body'))) { return; }

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	function el(tag, cls, html) {
		var n = document.createElement(tag);
		if (cls) { n.className = cls; }
		if (html) { n.innerHTML = html; }
		return n;
	}

	var ICON = {
		close: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
		prev: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>',
		next: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>',
		play: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z" class="f"/></svg>',
		pause: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>',
		full: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>',
		down: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>',
		share: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.4M8.2 13.2l7.6 4.4"/></svg>'
	};

	var NETS = [
		['facebook', 'Facebook', 'f', function (u) { return 'https://www.facebook.com/sharer/sharer.php?u=' + u; }],
		['twitter', 'X', 'X', function (u, t) { return 'https://x.com/intent/post?url=' + u + '&text=' + t; }],
		['pinterest', 'Pinterest', 'P', function (u, t, i) { return 'https://pinterest.com/pin/create/button/?url=' + u + '&media=' + i + '&description=' + t; }],
		['linkedin', 'LinkedIn', 'in', function (u) { return 'https://www.linkedin.com/sharing/share-offsite/?url=' + u; }],
		['reddit', 'Reddit', 'R', function (u, t) { return 'https://www.reddit.com/submit?url=' + u + '&title=' + t; }],
		['whatsapp', 'WhatsApp', 'Wa', function (u, t) { return 'https://api.whatsapp.com/send?text=' + t + '%20' + u; }],
		['telegram', 'Telegram', 'Tg', function (u, t) { return 'https://t.me/share/url?url=' + u + '&text=' + t; }],
		['email', 'Email', '@', function (u, t) { return 'mailto:?subject=' + t + '&body=' + u; }],
		['copy', 'Copy Link', '&#10697;', null]
	];

	function screenOk() {
		var w = window.innerWidth;
		var size = w <= 640 ? 'small' : (w <= 1024 ? 'medium' : 'large');
		return !lb.devices || !lb.devices.length || lb.devices.indexOf(size) > -1;
	}

	ready(function () {
		var vertical = lb.direction === 'vertical';
		var thumbsPos = lb.thumbsPos || 'bottom';
		var cls = ['weelloow-lb', 'lb3', 'lb-skin-' + (lb.skin || 'dark'), 'lb-bar-' + (lb.barAlign || 'right'), 'lb-thumbs-' + thumbsPos,
			'lb-arrows-' + (lb.arrowPlace || 'beside'), 'lb-cap-' + (lb.capLayout || 'outside'), 'lb-cap-' + (lb.capPlace || 'bottom'),
			'lb-capbg-' + (lb.capBg || 'gradient'), 'lb-cap-al-' + (lb.capAlign || 'center'), 'lb-dir-' + (vertical ? 'v' : 'h'), 'lb-progress-' + (lb.progress || 'off')];
		if (lb.barBg) { cls.push('lb-bar-bg'); }
		if (lb.arrowBg) { cls.push('lb-arrow-bg'); }
		if (lb.scaleControls) { cls.push('lb-scale'); }
		if (lb.capHover) { cls.push('lb-cap-hover'); }
		if (!lb.arrows) { cls.push('lb-no-arrows'); }

		var box = el('div', cls.join(' '));
		box.hidden = true;
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-modal', 'true');
		box.setAttribute('aria-label', 'Lightbox');
		box.innerHTML = '<div class="weelloow-lb__top"><span class="weelloow-lb__count" aria-live="polite"></span><div class="weelloow-lb__bar"></div></div>' +
			'<div class="weelloow-lb__main"><button type="button" class="weelloow-lb__prev" aria-label="Previous">' + ICON.prev + '</button>' +
			'<div class="weelloow-lb__stage"><figure class="weelloow-lb__item"><div class="weelloow-lb__media"><img class="weelloow-lb__img" alt="" draggable="false"><div class="weelloow-lb__video" hidden></div><figcaption class="weelloow-lb__caption"><strong class="weelloow-lb__title"></strong><span class="weelloow-lb__desc"></span></figcaption></div></figure><span class="weelloow-lb__spin" hidden></span></div>' +
			'<button type="button" class="weelloow-lb__next" aria-label="Next">' + ICON.next + '</button></div>' +
			'<div class="weelloow-lb__thumbs"></div><div class="weelloow-lb__progress"><i></i></div>';
		document.body.appendChild(box);

		var q = function (s) { return box.querySelector(s); };
		var bar = q('.weelloow-lb__bar');
		var count = q('.weelloow-lb__count');
		var stage = q('.weelloow-lb__stage');
		var item = q('.weelloow-lb__item');
		var img = q('.weelloow-lb__img');
		var vid = q('.weelloow-lb__video');
		var cap = q('.weelloow-lb__caption');
		var capT = q('.weelloow-lb__title');
		var capD = q('.weelloow-lb__desc');
		var thumbs = q('.weelloow-lb__thumbs');
		var prog = q('.weelloow-lb__progress');
		var spin = q('.weelloow-lb__spin');
		var prevB = q('.weelloow-lb__prev');
		var nextB = q('.weelloow-lb__next');

		function tool(cls2, label, icon) {
			var b = el('button', 'weelloow-lb__btn ' + cls2, icon);
			b.type = 'button';
			b.setAttribute('aria-label', label);
			b.title = label;
			bar.appendChild(b);
			return b;
		}
		var bPlay = lb.playBtn ? tool('weelloow-lb__play', 'Start slideshow', ICON.play) : null;
		var canFull = !!(box.requestFullscreen || box.webkitRequestFullscreen);
		var bFull = lb.fullscreen && canFull ? tool('weelloow-lb__full', 'Full screen', ICON.full) : null;
		var bDown = null;
		if (lb.download) {
			bDown = el('a', 'weelloow-lb__btn weelloow-lb__download', ICON.down);
			bDown.setAttribute('aria-label', 'Download');
			bDown.title = 'Download';
			bDown.setAttribute('download', '');
			bar.appendChild(bDown);
		}
		var bShare = null;
		var menu = null;
		if (lb.share) {
			var wrap = el('div', 'weelloow-lb__sharewrap');
			bShare = el('button', 'weelloow-lb__btn weelloow-lb__share', ICON.share);
			bShare.type = 'button';
			bShare.setAttribute('aria-label', 'Share');
			bShare.setAttribute('aria-expanded', 'false');
			bShare.title = 'Share';
			menu = el('div', 'weelloow-lb__menu weelloow-lb__menu--' + (lb.shareStyle === 'grid' ? 'grid' : 'list'));
			menu.hidden = true;
			wrap.appendChild(bShare);
			wrap.appendChild(menu);
			bar.appendChild(wrap);
		}
		var bClose = tool('weelloow-lb__close', 'Close', ICON.close);
		count.hidden = !lb.counter;
		if (!lb.arrows) { prevB.hidden = nextB.hidden = true; }

		var items = [];
		var at = 0;
		var opener = null;
		var playing = false;
		var timer = 0;
		var idle = 0;
		var zoom = { s: 1, x: 0, y: 0 };
		var maxZoom = Math.max(1, parseFloat(lb.zoom) || 1);

		/* ---- autoplay */
		function stopTimer() { clearTimeout(timer); prog.classList.remove('is-running'); }
		function arm() {
			stopTimer();
			if (!playing || items.length < 2) { return; }
			var ms = lb.autoplayMs || 5000;
			prog.style.setProperty('--lb-ms', ms + 'ms');
			void prog.offsetWidth;
			if (lb.progress && lb.progress !== 'off') { prog.classList.add('is-running'); }
			timer = setTimeout(function () {
				if (!lb.loop && at === items.length - 1) { setPlaying(false); return; }
				show(at + 1, 1);
			}, ms);
		}
		function setPlaying(on) {
			playing = !!on && items.length > 1;
			if (bPlay) {
				bPlay.innerHTML = playing ? ICON.pause : ICON.play;
				bPlay.setAttribute('aria-label', playing ? 'Stop slideshow' : 'Start slideshow');
				bPlay.title = bPlay.getAttribute('aria-label');
			}
			box.classList.toggle('is-playing', playing);
			arm();
		}

		/* ---- zoom */
		function applyZoom(animate) {
			img.style.transition = animate ? 'transform .25s ease' : 'none';
			img.style.transform = zoom.s > 1 ? 'translate(' + zoom.x + 'px,' + zoom.y + 'px) scale(' + zoom.s + ')' : '';
			box.classList.toggle('is-zoomed', zoom.s > 1);
		}
		function clampPan() {
			var w = img.offsetWidth;
			var h = img.offsetHeight;
			var mx = (w * zoom.s - w) / 2;
			var my = (h * zoom.s - h) / 2;
			zoom.x = Math.max(-mx, Math.min(mx, zoom.x));
			zoom.y = Math.max(-my, Math.min(my, zoom.y));
		}
		function zoomTo(s, cx, cy, animate) {
			s = Math.max(1, Math.min(maxZoom, s));
			if (s === 1) { zoom = { s: 1, x: 0, y: 0 }; applyZoom(animate); return; }
			var r = img.getBoundingClientRect();
			var ox = r.left + r.width / 2 - zoom.x;
			var oy = r.top + r.height / 2 - zoom.y;
			var ux = (cx - ox - zoom.x) / zoom.s;
			var uy = (cy - oy - zoom.y) / zoom.s;
			zoom.x = cx - ox - s * ux;
			zoom.y = cy - oy - s * uy;
			zoom.s = s;
			clampPan();
			applyZoom(animate);
		}
		function resetZoom() { zoom = { s: 1, x: 0, y: 0 }; applyZoom(false); }

		/* ---- rendering */
		function animateIn(dir) {
			var ms = lb.slideMs === undefined ? 400 : lb.slideMs;
			if (!ms || !item.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
			var t = lb.transition || 'slide';
			var from;
			if (t === 'fade') { from = { opacity: 0 }; } else if (t === 'zoom') { from = { opacity: 0, transform: 'scale(.9)' }; } else {
				var d = (dir || 1) * 60;
				from = { opacity: 0, transform: vertical ? 'translateY(' + d + 'px)' : 'translateX(' + d + 'px)' };
			}
			item.animate([from, { opacity: 1, transform: 'none' }], { duration: ms, easing: 'cubic-bezier(.2,.7,.2,1)' });
		}
		function embed(it) {
			vid.innerHTML = '';
			var node;
			if (it.kind === 'file') {
				node = document.createElement('video');
				node.controls = true;
				node.playsInline = true;
				node.autoplay = !!lb.vidAuto;
				node.src = it.src;
			} else {
				node = document.createElement('iframe');
				node.allow = 'autoplay; fullscreen; picture-in-picture';
				node.setAttribute('allowfullscreen', '');
				node.title = it.title || 'Video';
				node.src = it.src + (lb.vidAuto ? (it.src.indexOf('?') < 0 ? '?' : '&') + 'autoplay=1' : '');
			}
			vid.appendChild(node);
		}
		function show(k, dir) {
			if (!items.length) { return; }
			if (lb.loop) { k = (k + items.length) % items.length; } else { k = Math.max(0, Math.min(items.length - 1, k)); }
			var changed = k !== at || box.hidden;
			at = k;
			var it = items[at];
			var isVid = it.kind !== 'img';
			resetZoom();
			box.classList.toggle('is-video', isVid);
			img.hidden = isVid;
			vid.hidden = !isVid;
			if (isVid) {
				embed(it);
				spin.hidden = true;
			} else {
				vid.innerHTML = '';
				spin.hidden = false;
				img.onload = img.onerror = function () { spin.hidden = true; };
				img.src = it.src;
				img.alt = it.alt || '';
				if (img.complete) { spin.hidden = true; }
			}
			var tx = it.text && it.text !== 'inherit' ? it.text : '';
			var showT = tx ? (tx === 'titles' || tx === 'title_and_caption') : lb.title;
			var showC = tx ? (tx === 'captions' || tx === 'title_and_caption') : lb.caption;
			capT.textContent = showT ? (it.title || '') : '';
			capD.textContent = showC ? (it.caption || '') : '';
			capT.hidden = !capT.textContent;
			capD.hidden = !capD.textContent;
			cap.hidden = capT.hidden && capD.hidden;
			box.classList.remove('cap-shown');
			count.textContent = (at + 1) + ' / ' + items.length;
			if (bDown) { bDown.href = it.src; bDown.hidden = it.kind === 'frame'; }
			Array.prototype.forEach.call(thumbs.children, function (t, n) {
				t.classList.toggle('is-active', n === at);
				if (n === at && t.scrollIntoView && !box.hidden) { try { t.scrollIntoView({ block: 'nearest', inline: 'nearest' }); } catch (e) { void e; } }
			});
			prevB.disabled = !lb.loop && at === 0;
			nextB.disabled = !lb.loop && at === items.length - 1;
			if (lb.deeplink && window.history && history.replaceState) { history.replaceState(null, '', '#lb-' + (it.gid || 'g') + '-' + (at + 1)); }
			if (changed && dir) { animateIn(dir); }
			if (menu) { menu.hidden = true; bShare.setAttribute('aria-expanded', 'false'); }
			arm();
		}
		function go(step) { if (items.length > 1) { show(at + step, step); } }

		/* ---- share menu */
		function buildMenu() {
			if (!menu) { return; }
			menu.innerHTML = '';
			var it = items[at] || {};
			var page = encodeURIComponent(location.href.split('#')[0]);
			var title = encodeURIComponent(document.title);
			var media = encodeURIComponent(it.src || '');
			NETS.forEach(function (n) {
				var a = el('a', 'weelloow-lb__net weelloow-lb__net--' + n[0], '<span class="weelloow-lb__neticon">' + n[2] + '</span><span class="weelloow-lb__netname">' + n[1] + '</span>');
				if (n[3]) {
					a.href = n[3](page, title, media);
					if (n[0] !== 'email') { a.target = '_blank'; a.rel = 'noopener noreferrer'; }
				} else {
					a.href = '#';
					a.addEventListener('click', function (e) {
						e.preventDefault();
						var u = it.kind === 'img' ? it.src : location.href.split('#')[0];
						if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(u); }
						a.classList.add('is-copied');
						setTimeout(function () { a.classList.remove('is-copied'); }, 1500);
					});
				}
				a.title = n[1];
				menu.appendChild(a);
			});
		}

		/* ---- idle */
		function wake() {
			box.classList.remove('is-idle');
			clearTimeout(idle);
			if (lb.autohide) { idle = setTimeout(function () { if (!menu || menu.hidden) { box.classList.add('is-idle'); } }, lb.autohideMs || 3000); }
		}

		/* ---- open / close */
		function keys(e) {
			if (e.key === 'Escape') { if (menu && !menu.hidden) { menu.hidden = true; } else { close(); } return; }
			if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); go(-1); }
			if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); go(1); }
			if (e.key === 'Tab') {
				var f = Array.prototype.filter.call(box.querySelectorAll('button:not([hidden]):not(:disabled),a[href]:not([hidden])'), function (n) { return n.offsetParent !== null; });
				if (!f.length) { return; }
				var i = f.indexOf(document.activeElement);
				if (e.shiftKey && i <= 0) { e.preventDefault(); f[f.length - 1].focus(); } else if (!e.shiftKey && i === f.length - 1) { e.preventDefault(); f[0].focus(); }
			}
			wake();
		}
		function flip(from) {
			var ms = lb.openMs === undefined ? 400 : lb.openMs;
			if (!from || !ms || !img.animate || items[at].kind !== 'img' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
			var a = from.getBoundingClientRect();
			var run = function () {
				var b = img.getBoundingClientRect();
				if (!b.width || !a.width) { return; }
				var sx = a.width / b.width;
				var sy = a.height / b.height;
				var dx = a.left + a.width / 2 - (b.left + b.width / 2);
				var dy = a.top + a.height / 2 - (b.top + b.height / 2);
				img.animate([{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(' + sx + ',' + sy + ')' }, { transform: 'none' }], { duration: ms, easing: 'cubic-bezier(.2,.7,.2,1)' });
			};
			if (img.complete && img.naturalWidth) { run(); } else { img.addEventListener('load', run, { once: true }); }
		}
		function open(list, k, from) {
			items = list;
			opener = from || null;
			thumbs.innerHTML = '';
			var multi = items.length > 1;
			if (thumbsPos !== 'none' && multi) {
				items.forEach(function (it, n) {
					var t = el('button', 'weelloow-lb__thumb');
					t.type = 'button';
					t.setAttribute('aria-label', 'Show item ' + (n + 1));
					if (it.kind === 'img') { var ti = el('img'); ti.src = it.thumb || it.src; ti.alt = ''; ti.loading = 'lazy'; t.appendChild(ti); } else { t.innerHTML = '<span>&#9654;</span>'; }
					t.addEventListener('click', function () { show(n, n > at ? 1 : -1); });
					thumbs.appendChild(t);
				});
			}
			thumbs.hidden = !(thumbsPos !== 'none' && multi);
			box.classList.toggle('has-thumbs', !thumbs.hidden);
			box.classList.toggle('is-single', !multi);
			if (lb.arrows) { prevB.hidden = nextB.hidden = !multi; }
			if (bPlay) { bPlay.hidden = !multi; }
			box.hidden = false;
			document.documentElement.classList.add('weelloow-lb-open');
			show(k, 0);
			buildMenu();
			flip(from);
			setPlaying(!!lb.autoplay);
			wake();
			document.addEventListener('keydown', keys);
			bClose.focus();
		}
		function close() {
			setPlaying(false);
			clearTimeout(idle);
			box.hidden = true;
			document.documentElement.classList.remove('weelloow-lb-open');
			img.removeAttribute('src');
			vid.innerHTML = '';
			resetZoom();
			if (menu) { menu.hidden = true; }
			document.removeEventListener('keydown', keys);
			var fs = document.fullscreenElement || document.webkitFullscreenElement;
			if (fs) { (document.exitFullscreen || document.webkitExitFullscreen).call(document); }
			if (lb.deeplink && window.history && history.replaceState && /^#lb-/.test(location.hash)) { history.replaceState(null, '', location.pathname + location.search); }
			if (opener && opener.focus) { try { opener.focus({ preventScroll: true }); } catch (e) { void e; } }
		}

		/* ---- collecting items */
		var FEAT = '.weelloow-featured img,.wp-block-post-featured-image img';
		var isSingle = document.body.classList.contains('single');
		function textOf(n) { return n ? (n.textContent || '').trim() : ''; }
		function imgItem(im, gid) {
			var a = im.closest('a');
			var linked = a && /\.(jpe?g|png|gif|webp|avif|svg)(\?|$)/i.test(a.href) ? a.href : '';
			var fig = im.closest('figure');
			var fc = fig ? fig.querySelector('figcaption') : null;
			return {
				kind: 'img',
				src: im.getAttribute('data-full') || linked || im.currentSrc || im.src,
				thumb: im.currentSrc || im.src,
				alt: im.alt || '',
				title: im.getAttribute('data-title') || im.title || (a && a.title) || '',
				caption: textOf(fc) || im.getAttribute('data-caption') || im.alt || '',
				gid: gid,
				text: (im.closest('[data-lb-text]') || { getAttribute: function () { return ''; } }).getAttribute('data-lb-text') || '',
				el: im
			};
		}
		function vidItem(a) {
			var h = a.href;
			var m;
			var base = { title: a.title || '', caption: textOf(a), alt: textOf(a), el: a, gid: 'v' };
			if ((m = h.match(/(?:youtube\.com\/watch\?(?:.*&)?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{6,15})/))) { base.kind = 'frame'; base.src = 'https://www.youtube-nocookie.com/embed/' + m[1]; return base; }
			if ((m = h.match(/vimeo\.com\/(?:video\/)?(\d+)/))) { base.kind = 'frame'; base.src = 'https://player.vimeo.com/video/' + m[1]; return base; }
			if (/\.(mp4|webm|ogv)(\?|$)/i.test(h)) { base.kind = 'file'; base.src = h; return base; }
			return null;
		}
		function usable(im) { return im.tagName === 'IMG' && !im.closest('.weelloow-lb') && !im.closest('.weelloow-slider__thumb'); }
		function setFor(im) {
			var feat = lb.featured && isSingle && im.matches(FEAT);
			if (feat) {
				var scope = lb.behavior === 'individual' ? (im.closest('.weelloow-featured,.weelloow-slider') || im.parentNode) : document;
				return { list: Array.prototype.filter.call(scope.querySelectorAll(FEAT), usable), gid: 'f' };
			}
			if (!lb.group) { return { list: [im], gid: 'i' }; }
			var gal = im.closest('.wp-block-gallery,.gallery');
			var all = Array.prototype.filter.call(document.querySelectorAll(lb.selector), function (x) { return usable(x) && !x.matches(FEAT); });
			if (gal) { return { list: all.filter(function (x) { return gal.contains(x); }), gid: 'g' + Array.prototype.indexOf.call(document.querySelectorAll('.wp-block-gallery,.gallery'), gal) }; }
			return { list: all.filter(function (x) { return !x.closest('.wp-block-gallery,.gallery'); }), gid: 'c' };
		}
		var match = lb.selector + (lb.featured && isSingle ? ',' + FEAT : '');
		window.weelloowLightboxOpen = function (im) { var s = setFor(im); var k = s.list.indexOf(im); if (k < 0) { s = { list: [im], gid: 'i' }; k = 0; } open(s.list, k, im); };

		document.addEventListener('click', function (e) {
			if (!box.hidden || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) { return; }
			if (!screenOk()) { return; }
			if (lb.video) {
				var va = e.target.closest('.wp-block-post-content a,.entry-content a');
				var vi = va ? vidItem(va) : null;
				if (vi) { e.preventDefault(); open([vi], 0, va); return; }
			}
			var im = e.target.closest(match);
			if (!im || !usable(im)) { return; }
			var link = im.closest('a');
			if (link && !/\.(jpe?g|png|gif|webp|avif|svg)(\?|$)/i.test(link.href)) { return; }
			e.preventDefault();
			var set = setFor(im);
			if (set.list.indexOf(im) < 0) { set.list = [im]; }
			open(set.list.map(function (x) { return imgItem(x, set.gid); }), set.list.indexOf(im), im);
		});

		/* ---- controls */
		prevB.addEventListener('click', function () { go(-1); });
		nextB.addEventListener('click', function () { go(1); });
		bClose.addEventListener('click', close);
		if (bPlay) { bPlay.addEventListener('click', function () { setPlaying(!playing); }); }
		if (bFull) {
			bFull.addEventListener('click', function () {
				var on = document.fullscreenElement || document.webkitFullscreenElement;
				if (on) { (document.exitFullscreen || document.webkitExitFullscreen).call(document); } else { (box.requestFullscreen || box.webkitRequestFullscreen).call(box); }
			});
		}
		if (bShare) {
			bShare.addEventListener('click', function (e) {
				e.stopPropagation();
				buildMenu();
				menu.hidden = !menu.hidden;
				bShare.setAttribute('aria-expanded', menu.hidden ? 'false' : 'true');
			});
		}
		box.addEventListener('click', function (e) {
			if (menu && !menu.hidden && !e.target.closest('.weelloow-lb__sharewrap')) { menu.hidden = true; bShare.setAttribute('aria-expanded', 'false'); }
			var bg = e.target === box || e.target === stage || e.target.classList.contains('weelloow-lb__main') || e.target === item;
			if (lb.overlayClose && bg && zoom.s === 1) { close(); }
		});

		/* image click: zoom (or show the caption on touch) */
		var lastTap = 0;
		var moved = false;
		img.addEventListener('click', function (e) {
			if (moved) { return; }
			if (maxZoom > 1) {
				if (zoom.s > 1) { zoomTo(1, e.clientX, e.clientY, true); } else { zoomTo(maxZoom, e.clientX, e.clientY, true); }
			} else if (lb.capHover) {
				box.classList.toggle('cap-shown');
			}
		});

		/* wheel: navigate or zoom; trackpad pinch (ctrlKey) always zooms */
		var wheelAt = 0;
		box.addEventListener('wheel', function (e) {
			if (box.hidden) { return; }
			e.preventDefault();
			if ((e.ctrlKey || lb.mousewheel === 'zoom') && maxZoom > 1 && items[at] && items[at].kind === 'img') {
				zoomTo(zoom.s * (e.deltaY < 0 ? 1.15 : 1 / 1.15), e.clientX, e.clientY, false);
				return;
			}
			var now = Date.now();
			var d = Math.abs(e.deltaY) > Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
			if (now - wheelAt < 450 || Math.abs(d) < 4) { return; }
			wheelAt = now;
			go(d > 0 ? 1 : -1);
		}, { passive: false });

		/* pointer: pan when zoomed, pinch zoom, swipe to change / close */
		var pts = {};
		var start = null;
		var pinch = null;
		stage.addEventListener('pointerdown', function (e) {
			pts[e.pointerId] = { x: e.clientX, y: e.clientY };
			var ids = Object.keys(pts);
			moved = false;
			if (ids.length === 2 && maxZoom > 1) {
				var a = pts[ids[0]];
				var b = pts[ids[1]];
				pinch = { d: Math.hypot(a.x - b.x, a.y - b.y), s: zoom.s, cx: (a.x + b.x) / 2, cy: (a.y + b.y) / 2 };
				start = null;
			} else if (ids.length === 1) {
				start = { x: e.clientX, y: e.clientY, zx: zoom.x, zy: zoom.y, t: Date.now() };
			}
			wake();
		});
		stage.addEventListener('pointermove', function (e) {
			if (!pts[e.pointerId]) { return; }
			pts[e.pointerId] = { x: e.clientX, y: e.clientY };
			var ids = Object.keys(pts);
			if (pinch && ids.length === 2) {
				var a = pts[ids[0]];
				var b = pts[ids[1]];
				var s = pinch.s * Math.hypot(a.x - b.x, a.y - b.y) / (pinch.d || 1);
				zoomTo(s, pinch.cx, pinch.cy, false);
				moved = true;
				return;
			}
			if (!start) { return; }
			var dx = e.clientX - start.x;
			var dy = e.clientY - start.y;
			if (Math.abs(dx) + Math.abs(dy) > 6) { moved = true; }
			if (zoom.s > 1) {
				zoom.x = start.zx + dx;
				zoom.y = start.zy + dy;
				clampPan();
				applyZoom(false);
			} else if (moved) {
				item.style.transition = 'none';
				item.style.transform = vertical ? 'translateY(' + dy + 'px)' : 'translateX(' + dx + 'px)';
				if (lb.swipeClose) { item.style.opacity = String(Math.max(0.3, 1 - Math.abs(vertical ? dx : dy) / 400)); }
			}
		});
		function endPointer(e) {
			delete pts[e.pointerId];
			if (pinch) { if (Object.keys(pts).length < 2) { pinch = null; } return; }
			if (!start) { return; }
			var dx = e.clientX - start.x;
			var dy = e.clientY - start.y;
			var s0 = start;
			start = null;
			item.style.transform = '';
			item.style.opacity = '';
			item.style.transition = '';
			if (zoom.s > 1 || !moved) { setTimeout(function () { moved = false; }, 0); return; }
			var along = vertical ? dy : dx;
			var across = vertical ? dx : dy;
			var fast = Date.now() - s0.t < 300;
			if (lb.swipeClose && Math.abs(across) > 90 && Math.abs(across) > Math.abs(along)) { close(); } else if (Math.abs(along) > (fast ? 30 : 70) && Math.abs(along) > Math.abs(across)) { go(along < 0 ? 1 : -1); }
			setTimeout(function () { moved = false; }, 0);
		}
		stage.addEventListener('pointerup', endPointer);
		stage.addEventListener('pointercancel', endPointer);
		box.addEventListener('mousemove', wake);
		box.addEventListener('touchstart', wake, { passive: true });

		/* ---- deeplink: #lb-<gallery>-<n> */
		if (lb.deeplink) {
			var hm = /^#lb-([a-z0-9]+)-(\d+)$/i.exec(location.hash);
			if (hm) {
				var cands = Array.prototype.filter.call(document.querySelectorAll(match), usable);
				for (var c = 0; c < cands.length; c++) {
					var set = setFor(cands[c]);
					if (set.gid === hm[1]) {
						var n0 = parseInt(hm[2], 10) - 1;
						if (n0 >= 0 && n0 < set.list.length) { open(set.list.map(function (x) { return imgItem(x, set.gid); }), n0, null); }
						break;
					}
				}
			}
		}
	});
})();
