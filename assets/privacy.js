/**
 * WeellooW Privacy & Consent (patch 283): Avada 7.17 consent bar, settings panel,
 * embed placeholders, consent-gated code and Google Consent Mode v2 updates.
 * Needs window.weelloowOpts.privacy (Parity\Privacy::js). No dependencies.
 */
(function () {
	'use strict';

	var opts = window.weelloowOpts || {};
	var pv = opts.privacy || {};
	if (!pv.cookie) { return; }

	var OLD = { analytics: 'statistics', marketing: 'tracking', functional: 'embeds' };
	var EMBEDS = ['youtube', 'vimeo', 'soundcloud', 'facebook', 'flickr', 'twitter', 'gmaps', 'openstreetmap', 'instagram'];

	function readCookie() {
		var m = document.cookie.match(new RegExp('(?:^|; )' + pv.cookie + '=([^;]*)'));
		return m ? decodeURIComponent(m[1]) : null;
	}

	/* Every key the site can ask for. */
	function allKeys() {
		var keys = (pv.types || []).slice();
		['statistics', 'tracking', 'embeds'].concat(pv.snips || []).forEach(function (k) { if (keys.indexOf(k) < 0) { keys.push(k); } });
		return keys;
	}

	/* Consent list from the cookie; null when no choice was made yet. */
	function parse(v) {
		if (v === null || v === undefined) { return null; }
		if (v === 'accepted') { return allKeys(); }
		if (v === 'declined') { return []; }
		if (v.indexOf('v2:') === 0) { return v.slice(3).split(',').filter(Boolean); }
		if (v.indexOf('custom:') === 0) {
			var out = [];
			v.slice(7).split(',').forEach(function (c) {
				var k = OLD[c];
				if (!k) { return; }
				out.push(k);
				if (k === 'statistics') { out.push('google_analytics_storage'); }
				if (k === 'tracking') { out.push('google_ad_storage', 'google_ad_user_data', 'google_ad_personalization', 'hubspot'); }
				if (k === 'embeds') { out = out.concat(EMBEDS); }
			});
			return out;
		}
		return [];
	}

	var consent = parse(readCookie());

	function has(key) {
		if (!pv.tools) { return true; }
		if (OLD[key]) { key = OLD[key]; }
		return !!consent && consent.indexOf(key) >= 0;
	}

	function write(list) {
		consent = list.filter(function (k, i) { return k && list.indexOf(k) === i; });
		document.cookie = pv.cookie + '=' + encodeURIComponent('v2:' + consent.join(',')) + ';max-age=' + ((pv.days || 30) * 86400) + ';path=/;SameSite=Lax';
		apply();
		document.dispatchEvent(new CustomEvent('weelloow:consent', { detail: 'v2:' + consent.join(',') }));
	}

	/* Run what consent allows. */
	function runCode() {
		document.querySelectorAll('template.weelloow-consent-code').forEach(function (t) {
			if (t.getAttribute('data-ran') || !has(t.getAttribute('data-cat'))) { return; }
			t.setAttribute('data-ran', '1');
			var holder = document.createElement('div');
			holder.innerHTML = t.innerHTML;
			Array.prototype.slice.call(holder.childNodes).forEach(function (n) {
				if (n.nodeName === 'SCRIPT') {
					var s = document.createElement('script');
					for (var k = 0; k < n.attributes.length; k++) { s.setAttribute(n.attributes[k].name, n.attributes[k].value); }
					s.text = n.text;
					document.body.appendChild(s);
				} else { document.body.appendChild(n); }
			});
		});
		if (opts.forms && opts.forms.hubspot && (has('hubspot') || has('tracking')) && !document.getElementById('hs-script-loader')) {
			var hs = document.createElement('script');
			hs.id = 'hs-script-loader';
			hs.async = true;
			hs.src = 'https://js.hs-scripts.com/' + encodeURIComponent(opts.forms.hubspot) + '.js';
			document.body.appendChild(hs);
		}
	}

	function loadGate(g) {
		var t = g.querySelector('template');
		var parent = g.parentNode;
		if (!t || !parent) { return; }
		var holder = document.createElement('div');
		holder.innerHTML = t.innerHTML;
		while (holder.firstChild) { parent.insertBefore(holder.firstChild, g); }
		parent.removeChild(g);
	}

	function apply() {
		runCode();
		document.querySelectorAll('.weelloow-embed-gate').forEach(function (g) {
			if (has(g.getAttribute('data-type') || g.getAttribute('data-cat'))) { loadGate(g); }
		});
		if (typeof window.gtag === 'function' && pv.google && consent) {
			var u = {};
			Object.keys(pv.google).forEach(function (k) {
				if ((pv.types || []).indexOf(k) >= 0) { u[pv.google[k]] = has(k) ? 'granted' : 'denied'; }
			});
			if (Object.keys(u).length) { window.gtag('consent', 'update', u); }
		}
	}

	window.weelloowConsent = {
		has: has,
		list: function () { return consent ? consent.slice() : null; },
		grant: function (keys) { write((consent || []).concat(keys)); }
	};

	/* Placeholders. */
	document.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('.weelloow-embed-gate__btn');
		if (!b) { return; }
		var g = b.closest('.weelloow-embed-gate');
		var type = g.getAttribute('data-type') || OLD[g.getAttribute('data-cat')] || g.getAttribute('data-cat');
		if (pv.tools && type) { write((consent || []).concat([type])); } else { loadGate(g); }
	});

	apply();

	/* Consent bar. */
	var bar = document.querySelector('.weelloow-cookie--v2');
	if (!bar) { return; }
	var primary = bar.querySelector('.weelloow-cookie__accept');
	var panel = bar.querySelector('.weelloow-cookie__settings');
	var mode = bar.getAttribute('data-mode') || 'dismiss';
	var changed = false;
	var reopen = null;

	function checks() { return panel ? Array.prototype.slice.call(panel.querySelectorAll('[data-consent-key]')) : []; }

	function fill(list) {
		checks().forEach(function (c) { c.checked = list.indexOf(c.getAttribute('data-consent-key')) >= 0; });
		syncGroups();
	}

	function syncGroups() {
		if (!panel) { return; }
		panel.querySelectorAll('.weelloow-cc__group').forEach(function (g) {
			var all = Array.prototype.slice.call(g.closest('.weelloow-cc__cat').querySelectorAll('[data-consent-key]'));
			var on = all.filter(function (c) { return c.checked; }).length;
			g.checked = all.length > 0 && on === all.length;
			g.indeterminate = on > 0 && on < all.length;
		});
	}

	function close() {
		bar.hidden = true;
		if (reopen) { reopen.hidden = false; }
	}

	function selection() {
		return checks().filter(function (c) { return c.checked; }).map(function (c) { return c.getAttribute('data-consent-key'); });
	}

	function setOpen(open) {
		if (!panel) { return; }
		panel.hidden = !open;
		bar.classList.toggle('is-expanded', open);
		bar.querySelectorAll('.weelloow-cookie__settings-link,.weelloow-cookie__prefs').forEach(function (l) { l.setAttribute('aria-expanded', open ? 'true' : 'false'); });
	}

	fill(consent || pv.defaults || []);

	bar.addEventListener('click', function (e) {
		var t = e.target;
		if (t.closest('.weelloow-cookie__settings-link,.weelloow-cookie__prefs')) {
			e.preventDefault();
			setOpen(panel ? panel.hidden : false);
			return;
		}
		if (t.closest('.weelloow-cookie__accept')) {
			if (panel && !panel.hidden) { write(selection()); } else if (mode === 'save') { write((pv.defaults || []).slice()); } else { write(consent || []); }
			close();
			return;
		}
		if (t.closest('.weelloow-cookie__all')) {
			var keys = allKeys();
			checks().forEach(function (c) { if (keys.indexOf(c.getAttribute('data-consent-key')) < 0) { keys.push(c.getAttribute('data-consent-key')); } });
			write(keys);
			close();
			return;
		}
		if (t.closest('.weelloow-cookie__decline')) {
			write([]);
			close();
			return;
		}
		var more = t.closest('.weelloow-cc__more');
		if (more) {
			var d = more.parentNode.querySelector('.weelloow-cc__desc');
			if (d) { d.hidden = !d.hidden; more.setAttribute('aria-expanded', d.hidden ? 'false' : 'true'); }
			return;
		}
		var tab = t.closest('.weelloow-cc__tab');
		if (tab) {
			panel.querySelectorAll('.weelloow-cc__tab').forEach(function (b) {
				var on = b === tab;
				b.setAttribute('aria-selected', on ? 'true' : 'false');
				var p = document.getElementById(b.getAttribute('aria-controls'));
				if (p) { p.hidden = !on; }
			});
		}
	});

	bar.addEventListener('change', function (e) {
		var g = e.target.closest('.weelloow-cc__group');
		if (g) {
			g.closest('.weelloow-cc__cat').querySelectorAll('[data-consent-key]').forEach(function (c) { c.checked = g.checked; });
		}
		syncGroups();
		if (!changed && primary) {
			changed = true;
			primary.hidden = false;
			if (primary.getAttribute('data-update')) { primary.textContent = primary.getAttribute('data-update'); }
		}
	});

	if (pv.reopen) {
		reopen = document.createElement('button');
		reopen.type = 'button';
		reopen.className = 'weelloow-cookie-reopen';
		reopen.textContent = pv.reopenLabel || 'Cookie settings';
		reopen.hidden = consent === null;
		reopen.addEventListener('click', function () {
			fill(consent || []);
			bar.hidden = false;
			reopen.hidden = true;
			setOpen(true);
		});
		document.body.appendChild(reopen);
	}

	if (consent === null && pv.bar !== false) {
		var show = function () { bar.hidden = false; };
		if (pv.delay) { setTimeout(show, pv.delay); } else { show(); }
		if (pv.scrollAccept) {
			var onScroll = function () {
				if (window.pageYOffset > 200 && !bar.hidden) {
					window.removeEventListener('scroll', onScroll);
					write(allKeys());
					close();
				}
			};
			window.addEventListener('scroll', onScroll, { passive: true });
		}
	}
})();
