(function () {
	'use strict';

	var form = document.querySelector('.weeo-form');
	if (!form) { return; }

	var tabs = form.querySelectorAll('[data-weeo-tab]');
	var panels = form.querySelectorAll('[data-weeo-panel]');
	var sectionInput = form.querySelector('[data-weeo-section]');

	function show(id) {
		tabs.forEach(function (t) {
			var on = t.getAttribute('data-weeo-tab') === id;
			t.classList.toggle('is-active', on);
			t.setAttribute('aria-selected', on ? 'true' : 'false');
		});
		panels.forEach(function (p) {
			p.classList.toggle('is-active', p.getAttribute('data-weeo-panel') === id);
		});
		if (sectionInput) { sectionInput.value = id; }
		try { history.replaceState(null, '', '#' + id); } catch (e) { /* ignore */ }
	}

	tabs.forEach(function (t) {
		t.addEventListener('click', function () { show(t.getAttribute('data-weeo-tab')); });
	});

	/* Accordion pages (Builder Elements): several can be open at once. */
	function setAcc(group, on) {
		group.classList.toggle('is-open', on);
		var b = group.querySelector('[data-weeo-acc]');
		if (b) { b.setAttribute('aria-expanded', on ? 'true' : 'false'); }
	}
	form.addEventListener('click', function (e) {
		var h = e.target.closest('[data-weeo-acc]');
		if (!h) { return; }
		var g = h.closest('.weeo-group');
		setAcc(g, !g.classList.contains('is-open'));
	});

	/* Sub-tabs inside a section. */
	function showSub(panel, gid) {
		if (panel.classList.contains('weeo-panel--acc')) { /* wee-patch-1095: accordion page, open that one */
			var ag = panel.querySelector('[data-weeo-group="' + gid + '"]');
			if (ag) { setAcc(ag, true); ag.scrollIntoView({ block: 'start' }); }
			return;
		}
		panel.querySelectorAll('[data-weeo-sub]').forEach(function (b) {
			var on = b.getAttribute('data-weeo-sub') === gid;
			b.classList.toggle('is-active', on);
			b.setAttribute('aria-selected', on ? 'true' : 'false');
		});
		panel.querySelectorAll('[data-weeo-group]').forEach(function (g) {
			g.classList.toggle('is-active', g.getAttribute('data-weeo-group') === gid);
		});
		form.querySelectorAll('[data-weeo-subof="' + panel.getAttribute('data-weeo-panel') + '"]').forEach(function (b) {
			b.classList.toggle('is-active', b.getAttribute('data-weeo-sub') === gid);
		});
	}

	form.addEventListener('click', function (e) {
		var b = e.target.closest('[data-weeo-sub]');
		if (!b) { return; }
		var panel = b.closest('[data-weeo-panel]');
		if (!panel && b.hasAttribute('data-weeo-subof')) { /* weeo-subof-click */
			show(b.getAttribute('data-weeo-subof'));
			panel = form.querySelector('[data-weeo-panel="' + b.getAttribute('data-weeo-subof') + '"]');
		}
		if (!panel) { return; }
		showSub(panel, b.getAttribute('data-weeo-sub'));
		try { history.replaceState(null, '', '#' + panel.getAttribute('data-weeo-panel') + '/' + b.getAttribute('data-weeo-sub')); } catch (err) { /* ignore */ }
	});

	var fromHash = (location.hash || '').replace('#', '').split('/');
	if (fromHash[0] && form.querySelector('[data-weeo-tab="' + fromHash[0] + '"]')) {
		show(fromHash[0]);
		if (fromHash[1]) {
			var hp = form.querySelector('[data-weeo-panel="' + fromHash[0] + '"]');
			if (hp && hp.querySelector('[data-weeo-group="' + fromHash[1] + '"]')) { showSub(hp, fromHash[1]); }
		}
	}

	/* Search every option by its label or description. */
	var search = form.querySelector('[data-weeo-search]');
	if (search) {
		var rows = [];
		form.querySelectorAll('.weeo-row').forEach(function (row) {
			var panel = row.closest('[data-weeo-panel]');
			var group = row.closest('[data-weeo-group]');
			var label = row.querySelector('.weeo-row__label');
			rows.push({
				row: row,
				panel: panel,
				group: group,
				text: ((label ? label.textContent : '') + ' ' + (panel.querySelector('h2') ? panel.querySelector('h2').textContent : '') + ' ' + (group ? group.getAttribute('data-weeo-group-title') : '')).toLowerCase()
			});
		});

		var run = function () {
			var q = search.value.trim().toLowerCase();
			var words = q.split(/\s+/).filter(Boolean);
			var on = q.length > 1;
			form.classList.toggle('weeo-searching', on);
			form.querySelectorAll('.is-match,.has-match').forEach(function (n) { n.classList.remove('is-match', 'has-match'); });
			if (!on) { return; }
			rows.forEach(function (r) {
				var hit = words.every(function (w) { return r.text.indexOf(w) !== -1; });
				if (!hit) { return; }
				r.row.classList.add('is-match');
				r.panel.classList.add('has-match');
				if (r.group) { r.group.classList.add('has-match'); }
			});
		};
		search.addEventListener('input', run);
		search.addEventListener('keydown', function (e) {
			if (e.key === 'Enter') { e.preventDefault(); }
			if (e.key === 'Escape') { search.value = ''; run(); }
		});
	}

	/* Slide toggles. */
	form.addEventListener('click', function (e) {
		var sw = e.target.closest('[data-weeo-switch]');
		if (!sw) { return; }
		var input = document.getElementById(sw.getAttribute('data-weeo-switch'));
		var on = sw.getAttribute('aria-checked') !== 'true';
		sw.setAttribute('aria-checked', on ? 'true' : 'false');
		if (input) { input.value = on ? '1' : '0'; }
		refresh();
	});

	/* Rows that depend on another field of the same section. */
	function valueOf(name) {
		var radios = form.querySelectorAll('input[type=radio][name="' + name + '"]');
		if (radios.length) {
			var picked = form.querySelector('input[type=radio][name="' + name + '"]:checked');
			return picked ? picked.value : '';
		}
		var el = form.querySelector('[name="' + name + '"]');
		return el ? el.value : '';
	}

	function refresh() {
		form.querySelectorAll('[data-dep-name]').forEach(function (row) {
			row.hidden = valueOf(row.getAttribute('data-dep-name')) !== row.getAttribute('data-dep-value');
		});
	}

	form.addEventListener('change', refresh);
	refresh();

	/* Media library picker for image fields. */
	form.addEventListener('click', function (e) {
		var b = e.target.closest('[data-weeo-media]');
		if (!b || !window.wp || !wp.media) { return; }
		e.preventDefault();
		var input = document.getElementById(b.getAttribute('data-weeo-media'));
		var frame = wp.media({ multiple: false, library: { type: 'image' } });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			if (input) { input.value = a.url; input.dispatchEvent(new Event('input', { bubbles: true })); /* media-notify */ }
		});
		frame.open();
	});

	/* Colour swatches follow the text. */
	form.addEventListener('input', function (e) {
		var el = e.target;
		if (el.classList && el.classList.contains('weeo-color') && el.nextElementSibling) {
			el.nextElementSibling.style.background = el.value || 'transparent';
		}
	});

	/* Reset buttons ask once more, without a pop-up. */
	form.querySelectorAll('[data-weeo-confirm]').forEach(function (btn) {
		var label = btn.textContent;
		var timer = null;
		btn.addEventListener('click', function (e) {
			if (btn.classList.contains('is-confirming')) { return; }
			e.preventDefault();
			btn.classList.add('is-confirming');
			btn.textContent = btn.getAttribute('data-weeo-confirm');
			timer = setTimeout(function () {
				btn.classList.remove('is-confirming');
				btn.textContent = label;
			}, 4000);
		});
		btn.addEventListener('blur', function () {
			clearTimeout(timer);
			btn.classList.remove('is-confirming');
			btn.textContent = label;
		});
	});
})();

/* weeo:one-field-save */
(function () {
	var form = document.querySelector('.weeo form, form.weeo-form') || document.forms[0];
	if (!form || !window.FormData) { return; }
	form.addEventListener('submit', function () {
		var data = {};
		var els = form.querySelectorAll('[name^="opt["]');
		Array.prototype.forEach.call(els, function (el) {
			if (el.disabled) { return; }
			if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) { return; }
			var parts = el.name.replace(/\]$/, '').split('][');
			parts[0] = parts[0].replace(/^opt\[/, '');
			var node = data;
			for (var i = 0; i < parts.length - 1; i++) {
				if (typeof node[parts[i]] !== 'object' || node[parts[i]] === null) { node[parts[i]] = {}; }
				node = node[parts[i]];
			}
			var last = parts[parts.length - 1];
			if (last === '' ) { return; }
			node[last] = el.value;
		});
		var hidden = form.querySelector('input[name="weeo_json"]');
		if (!hidden) {
			hidden = document.createElement('input');
			hidden.type = 'hidden';
			hidden.name = 'weeo_json';
			form.appendChild(hidden);
		}
		hidden.value = JSON.stringify(data);
		Array.prototype.forEach.call(els, function (el) { el.disabled = true; });
	});
})();

/* range-slider v1: pairs a number input that has min and max with a draggable knob */
(function () {
	'use strict';
	var form = document.querySelector('.weeo-form');
	if (!form) { return; }

	function enhance(input) {
		if (input.closest('.weeo-range') || input.min === '' || input.max === '') { return; }
		var min = parseFloat(input.min), max = parseFloat(input.max);
		if (!(max > min)) { return; }
		var stepAttr = parseFloat(input.step);
		var step = stepAttr > 0 ? stepAttr : 1;
		var wrap = document.createElement('div');
		wrap.className = 'weeo-range';
		var track = document.createElement('div');
		track.className = 'weeo-range__track';
		var fill = document.createElement('div');
		fill.className = 'weeo-range__fill';
		var knob = document.createElement('div');
		knob.className = 'weeo-range__knob';
		knob.tabIndex = 0;
		knob.setAttribute('role', 'slider');
		knob.setAttribute('aria-valuemin', String(min));
		knob.setAttribute('aria-valuemax', String(max));
		var label = input.id && document.querySelector('label[for="' + input.id + '"]');
		if (label) { knob.setAttribute('aria-label', label.textContent.trim()); }
		track.appendChild(fill);
		track.appendChild(knob);
		input.parentNode.insertBefore(wrap, input);
		wrap.appendChild(input);
		wrap.appendChild(track);

		function clamp(v) { return Math.min(max, Math.max(min, v)); }
		function paint() {
			var v = parseFloat(input.value);
			if (isNaN(v)) { v = min; }
			var pct = (clamp(v) - min) / (max - min) * 100;
			knob.style.left = pct + '%';
			fill.style.width = pct + '%';
			knob.setAttribute('aria-valuenow', String(v));
		}
		function set(v, fire) {
			var dec = (String(step).split('.')[1] || '').length;
			v = clamp(Math.round((v - min) / step) * step + min);
			input.value = v.toFixed(dec);
			paint();
			if (fire) {
				input.dispatchEvent(new Event('input', { bubbles: true }));
				input.dispatchEvent(new Event('change', { bubbles: true }));
			}
		}
		function fromX(x) {
			var r = track.getBoundingClientRect();
			return min + (Math.min(Math.max(x - r.left, 0), r.width) / (r.width || 1)) * (max - min);
		}
		track.addEventListener('pointerdown', function (e) {
			e.preventDefault();
			knob.focus();
			set(fromX(e.clientX), true);
			try { track.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
			function move(ev) { set(fromX(ev.clientX), true); }
			function up() {
				track.removeEventListener('pointermove', move);
				track.removeEventListener('pointerup', up);
				track.removeEventListener('pointercancel', up);
			}
			track.addEventListener('pointermove', move);
			track.addEventListener('pointerup', up);
			track.addEventListener('pointercancel', up);
		});
		knob.addEventListener('keydown', function (e) {
			var v = parseFloat(input.value);
			if (isNaN(v)) { v = min; }
			var k = e.key, big = step * 10;
			if (k === 'ArrowRight' || k === 'ArrowUp') { set(v + step, true); }
			else if (k === 'ArrowLeft' || k === 'ArrowDown') { set(v - step, true); }
			else if (k === 'PageUp') { set(v + big, true); }
			else if (k === 'PageDown') { set(v - big, true); }
			else if (k === 'Home') { set(min, true); }
			else if (k === 'End') { set(max, true); }
			else { return; }
			e.preventDefault();
		});
		input.addEventListener('input', paint);
		input.addEventListener('change', paint);
		paint();
	}

	form.querySelectorAll('input[type=number][min][max]').forEach(enhance);
})();

/* avada-palette v1: wraps the palette colour fields in Avada-style collapsible items */
(function () {
	'use strict';
	var form = document.querySelector('.weeo-form');
	if (!form) { return; }
	var ids = ['primary', 'secondary', 'accent', 'light', 'text', 'background', 'surface', 'muted', 'line'];
	var pen = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M11.9 1.6l2.5 2.5-8.6 8.6-3.3.8.8-3.3z"/></svg>';
	var code = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M5.5 3.5L1 8l4.5 4.5 1-1L3 8l3.5-3.5zm5 0l-1 1L13 8l-3.5 3.5 1 1L15 8z"/></svg>';
	/* palette-all v1: every other colour field of the Colors section becomes the same palette item */
	var panel = document.querySelector('[data-weeo-panel="colors"]');
	var inputs = ids.map(function (slug) { return document.getElementById('weeo-colors-' + slug); });
	if (panel) {
		Array.prototype.forEach.call(panel.querySelectorAll('input.weeo-color'), function (el) {
			if (inputs.indexOf(el) === -1) { inputs.push(el); }
		});
	}
	inputs.forEach(function (input) {
		var slug = input ? input.id : '';
		if (!input || input.closest('.weeo-pal')) { return; }
		var row = input.closest('.weeo-row');
		var lab = row && row.querySelector('.weeo-row__label label');
		var pal = document.createElement('div');
		pal.className = 'weeo-pal';
		pal.innerHTML = '<div class="weeo-pal__title" role="button" tabindex="0" aria-expanded="false"><span class="weeo-pal__preview"></span><span class="weeo-pal__label"></span><span class="weeo-pal__actions">' + code + pen + '</span></div><div class="weeo-pal__content"><label></label></div>';
		var title = pal.querySelector('.weeo-pal__title');
		var preview = pal.querySelector('.weeo-pal__preview');
		pal.querySelector('.weeo-pal__label').textContent = lab ? lab.textContent.trim() : slug;
		var content = pal.querySelector('.weeo-pal__content');
		content.querySelector('label').textContent = 'Color Code';
		input.parentNode.insertBefore(pal, input);
		content.appendChild(input);
		function paint() { preview.style.backgroundColor = input.value || 'transparent'; }
		function toggle() {
			var open = pal.classList.toggle('is-open');
			title.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		title.addEventListener('click', toggle);
		title.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
		});
		input.addEventListener('input', paint);
		input.addEventListener('change', paint);
		paint();
	});
})();

/* avada-palette-editor v1: add, rename, recolour and remove extra palette colours */
(function () {
	'use strict';
	var form = document.querySelector('.weeo-form');
	if (!form) { return; }
	var trash = '<svg class="weeo-pal__del" viewBox="0 0 16 16" role="button" tabindex="0" aria-label="Delete colour"><path d="M6 1h4l1 1h3v2H2V2h3zM3 5h10l-1 10H4z"/></svg>';
	var pen = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M11.9 1.6l2.5 2.5-8.6 8.6-3.3.8.8-3.3z"/></svg>';

	form.querySelectorAll('[data-weeo-palette]').forEach(function (box) {
		var data = document.getElementById(box.getAttribute('data-weeo-palette'));
		var list = box.querySelector('.weeo-palette__list');
		var add = box.querySelector('.weeo-palette__add');
		var items = [];
		try { items = JSON.parse(data.value || '[]'); } catch (e) { items = []; }
		if (!Array.isArray(items)) { items = []; }

		function save() {
			data.value = JSON.stringify(items);
			data.dispatchEvent(new Event('change', { bubbles: true }));
		}

		function build(item) {
			var pal = document.createElement('div');
			pal.className = 'weeo-pal';
			pal.innerHTML = '<div class="weeo-pal__title" role="button" tabindex="0" aria-expanded="false"><span class="weeo-pal__preview"></span><span class="weeo-pal__label"></span><span class="weeo-pal__actions">' + trash + pen + '</span></div>' +
				'<div class="weeo-pal__content"><label>Color Name</label><input type="text" class="weeo-pal__name" maxlength="40"><label>Color Code</label><input type="text" class="weeo-pal__code" placeholder="#000000" autocomplete="off"></div>';
			var title = pal.querySelector('.weeo-pal__title');
			var prev = pal.querySelector('.weeo-pal__preview');
			var lab = pal.querySelector('.weeo-pal__label');
			var name = pal.querySelector('.weeo-pal__name');
			var code = pal.querySelector('.weeo-pal__code');
			name.value = item.label || '';
			code.value = item.color || '';
			function paint() { lab.textContent = item.label || item.id; prev.style.background = item.color || 'transparent'; }
			function toggle() { var o = pal.classList.toggle('is-open'); title.setAttribute('aria-expanded', o ? 'true' : 'false'); }
			title.addEventListener('click', function (e) {
				if (e.target.closest('.weeo-pal__del')) {
					items.splice(items.indexOf(item), 1);
					pal.parentNode.removeChild(pal);
					save();
					return;
				}
				toggle();
			});
			title.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); title.click(); }
			});
			name.addEventListener('input', function () { item.label = name.value; paint(); save(); });
			code.addEventListener('input', function () { item.color = code.value.trim(); paint(); save(); });
			paint();
			return pal;
		}

		items.forEach(function (it) { list.appendChild(build(it)); });

		add.addEventListener('click', function () {
			if (items.length >= 40) { return; }
			var n = items.length + 1;
			var item = { id: 'c' + Date.now().toString(36).slice(-5) + n, label: 'Color ' + (9 + n), color: '#cccccc' };
			items.push(item);
			var pal = build(item);
			pal.classList.add('is-open');
			list.appendChild(pal);
			save();
			pal.querySelector('.weeo-pal__name').focus();
		});
	});
})();

/* avada-controls-b v1: show/hide rules, 4-box spacing, colour with opacity, media preview */
(function () {
	'use strict';
	var form = document.querySelector('.weeo-form');
	if (!form) { return; }

	/* Show/hide rules: data-dep = [{n:name,v:rule}] (all must match). Rule: "a", "a|b" (any of), "!a" (not a), "!" (not empty). */
	function valueOf(name) {
		var radios = form.querySelectorAll('input[type=radio][name="' + name + '"]');
		if (radios.length) {
			var picked = form.querySelector('input[type=radio][name="' + name + '"]:checked');
			return picked ? picked.value : '';
		}
		var el = form.querySelector('[name="' + name + '"]');
		return el ? el.value : '';
	}
	function match(val, rule) {
		if (rule === '!') { return val !== ''; }
		if (rule.charAt(0) === '!') { return rule.slice(1).split('|').indexOf(val) === -1; }
		return rule.split('|').indexOf(val) !== -1;
	}
	function refreshDeps() {
		form.querySelectorAll('[data-dep]').forEach(function (row) {
			var list = [];
			try { list = JSON.parse(row.getAttribute('data-dep')); } catch (e) { list = []; }
			row.hidden = !list.every(function (c) { return match(valueOf(c.n), c.v); });
		});
	}
	['change', 'input', 'click'].forEach(function (ev) { form.addEventListener(ev, function () { setTimeout(refreshDeps, 0); }); });
	refreshDeps();

	/* 4-box spacing joins its boxes into one "t|r|b|l" value. */
	form.addEventListener('input', function (e) {
		var box = e.target.closest && e.target.closest('[data-weeo-space]');
		if (!box || !e.target.hasAttribute('data-weeo-side')) { return; }
		var parts = [];
		box.querySelectorAll('[data-weeo-side]').forEach(function (i) { parts[+i.getAttribute('data-weeo-side')] = i.value.trim(); });
		box.querySelector('input[type=hidden]').value = parts.join('|');
	});

	/* Colour: round swatch + text + popover with picker and opacity. */
	var probe = document.createElement('span');
	probe.style.display = 'none';
	document.body.appendChild(probe);
	function toRgba(value) {
		probe.style.color = '';
		probe.style.color = value;
		var m = (getComputedStyle(probe).color || '').match(/[\d.]+/g);
		if (!value || !probe.style.color || !m) { return null; }
		return { r: +m[0], g: +m[1], b: +m[2], a: m.length > 3 ? +m[3] : 1 };
	}
	function hex(n) { return ('0' + Math.round(n).toString(16)).slice(-2); }
	function build(input) {
		if (input.closest('.weeo-pal') || input.closest('.weeo-awbc')) { return; }
		var wrap = document.createElement('div');
		wrap.className = 'weeo-awbc';
		wrap.innerHTML = '<button type="button" class="weeo-awbc__dot" aria-label="Pick colour"><span></span></button><div class="weeo-awbc__pop" hidden><input type="color" aria-label="Colour"><label>Opacity <input type="range" min="0" max="1" step="0.01" value="1"></label></div>';
		var swatch = input.nextElementSibling && input.nextElementSibling.classList.contains('weeo-swatch') ? input.nextElementSibling : null;
		input.parentNode.insertBefore(wrap, input);
		wrap.insertBefore(input, wrap.querySelector('.weeo-awbc__pop'));
		if (swatch) { wrap.appendChild(swatch); }
		var dot = wrap.querySelector('.weeo-awbc__dot span');
		var pop = wrap.querySelector('.weeo-awbc__pop');
		var pick = pop.querySelector('input[type=color]');
		var alpha = pop.querySelector('input[type=range]');
		function paint() {
			dot.style.backgroundColor = input.value || 'transparent';
			var c = toRgba(input.value);
			if (c) { pick.value = '#' + hex(c.r) + hex(c.g) + hex(c.b); alpha.value = c.a; }
		}
		function write() {
			var c = toRgba(pick.value);
			var a = +alpha.value;
			input.value = a >= 1 ? pick.value : 'rgba(' + c.r + ',' + c.g + ',' + c.b + ',' + a + ')';
			paint();
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		pick.addEventListener('input', write);
		alpha.addEventListener('input', write);
		input.addEventListener('input', paint);
		wrap.querySelector('.weeo-awbc__dot').addEventListener('click', function () { pop.hidden = !pop.hidden; });
		document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) { pop.hidden = true; } });
		paint();
	}
	form.querySelectorAll('input.weeo-color').forEach(build);

	/* avada-media v1: image fields like Avada's media field (hidden URL, thumbnail, Upload + Remove). */
	form.querySelectorAll('.weeo-row--image input.weeo-image').forEach(function (input) {
		var box = document.createElement('div');
		box.className = 'weeo-media';
		input.parentNode.insertBefore(box, input);
		box.appendChild(input);
		var shot = document.createElement('div');
		shot.className = 'weeo-media__shot';
		shot.innerHTML = '<a class="weeo-media__link" target="_blank" rel="noopener"><img class="weeo-media__img" alt=""></a>';
		box.appendChild(shot);
		var link = shot.querySelector('a');
		var img = shot.querySelector('img');
		var bar = document.createElement('div');
		bar.className = 'weeo-media__btns';
		box.appendChild(bar);
		var choose = box.parentNode.querySelector('[data-weeo-media]');
		if (choose) { choose.classList.add('weeo-media__up'); bar.appendChild(choose); }
		var rm = document.createElement('button');
		rm.type = 'button';
		rm.className = 'button weeo-media__remove';
		rm.textContent = 'Remove';
		bar.appendChild(rm);
		function paint() {
			var url = input.value;
			if (url) { img.src = url; link.href = url; } else { img.removeAttribute('src'); link.removeAttribute('href'); }
			box.classList.toggle('has-image', !!url);
		}
		rm.addEventListener('click', function () { input.value = ''; paint(); input.dispatchEvent(new Event('input', { bubbles: true })); });
		input.addEventListener('input', paint);
		paint();
	});
})();

/* code-editor v1: Avada-style code editor (WordPress CodeMirror) for HTML code fields */
(function () {
	'use strict';
	var wpx = window.wp;
	if (!wpx || !wpx.codeEditor || !window.weeoCode) { return; }
	var cms = [];
	function boot(ta) {
		if (ta.getAttribute('data-code-ready')) { return; }
		ta.setAttribute('data-code-ready', '1');
		var cfg = JSON.parse(JSON.stringify(window.weeoCode));
		cfg.codemirror = cfg.codemirror || {};
		cfg.codemirror.lineNumbers = true;
		cfg.codemirror.lineWrapping = true;
		var kind = ta.getAttribute('data-code'); // code-editor v2: CSS / JS fields too
		if (kind === 'css' || kind === 'js') { cfg.codemirror.mode = kind === 'css' ? 'css' : 'javascript'; cfg.codemirror.lint = false; cfg.codemirror.gutters = []; }
		var inst = wpx.codeEditor.initialize(ta, cfg);
		var cm = inst && inst.codemirror;
		if (!cm) { return; }
		cm.on('change', function () {
			cm.save();
			ta.dispatchEvent(new Event('input', { bubbles: true }));
		});
		cms.push(cm);
		var box = cm.getWrapperElement();
		box.style.height = Math.max(200, (parseInt(ta.getAttribute('rows'), 10) || 0) * 22) + 'px';
		if (window.ResizeObserver) {
			new ResizeObserver(function () { cm.refresh(); }).observe(box.parentNode);
		}
	}
	function init() {
		[].forEach.call(document.querySelectorAll('textarea[data-code]'), boot);
	}
	document.addEventListener('click', function () { setTimeout(function () { cms.forEach(function (c) { c.refresh(); }); }, 60); });
	document.addEventListener('input', function () { setTimeout(function () { cms.forEach(function (c) { c.refresh(); }); }, 60); });
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();

/* avada-typo v1: build Avada typography boxes from their part fields (parts stay separate saved fields). */
(function () {
	'use strict';
	var ORDER = ['family', 'backup', 'variant', 'size', 'line_height', 'spacing', 'margin_top', 'margin_bottom', 'transform', 'color'];
	var HALF = { margin_top: 1, margin_bottom: 1 };
	var THIRD = { size: 1, line_height: 1, spacing: 1 };
	document.querySelectorAll('.weeo-typo[data-parts]').forEach(function (box) {
		var parts, labels;
		try { parts = JSON.parse(box.getAttribute('data-parts')) || {}; labels = JSON.parse(box.getAttribute('data-labels')) || {}; } catch (e) { return; }
		var grid = box.querySelector('.weeo-typo__grid');
		var preview = box.querySelector('.weeo-typo__preview');
		var own = box.closest('.weeo-row');
		var inputs = {};
		ORDER.forEach(function (role) {
			if (!parts[role]) { return; }
			var el = document.querySelector('[name="' + parts[role] + '"]');
			var row = el && el.closest('.weeo-row');
			var ctrl = row && row.querySelector('.weeo-row__control');
			if (!ctrl || row === own) { return; }
			var cell = document.createElement('div');
			cell.className = 'weeo-typo__cell' + (THIRD[role] ? ' weeo-typo__cell--third' : '') + (HALF[role] ? ' weeo-typo__cell--half' : '');
			var lab = document.createElement('div');
			lab.className = 'weeo-typo__label';
			lab.textContent = labels[role] || role;
			lab.title = lab.textContent;
			cell.appendChild(lab);
			while (ctrl.firstChild) { cell.appendChild(ctrl.firstChild); }
			grid.appendChild(cell);
			row.parentNode.removeChild(row);
			inputs[role] = el;
		});
		var PROP = { family: 'fontFamily', backup: '', variant: 'fontWeight', size: 'fontSize', line_height: 'lineHeight', spacing: 'letterSpacing', transform: 'textTransform', color: 'color', margin_top: '', margin_bottom: '' };
		function paint() {
			Object.keys(inputs).forEach(function (role) {
				var v = inputs[role].value || '';
				if (PROP[role]) { try { preview.style[PROP[role]] = v; } catch (e) { /* invalid value: keep the default */ } }
			});
		}
		box.addEventListener('input', paint);
		box.addEventListener('change', paint);
		paint();
	});
})();

/* avada-global-typo v1 (wee-patch-1191): Global Typography globe, measured on Avada 7.17.1. */
(function () {
	'use strict';
	var SUF = { variant: 'weight', size: 'size', line_height: 'lh', spacing: 'ls' };
	var PART_GLOBE = { family: 1, size: 1, line_height: 1, spacing: 1 };
	var GLOBE = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zm0 0c2.6 2.4 3.9 5.4 3.9 9s-1.3 6.6-3.9 9c-2.6-2.4-3.9-5.4-3.9-9S9.4 5.4 12 3zM3.5 9h17M3.5 15h17"/></svg>';
	var i18n = (window.weelloowTypoI18n || {});
	function t(k, d) { return i18n[k] || d; }
	function ref(slug, role) { return role === 'family' ? 'var(--wee-font-' + slug + ')' : 'var(--wee-fontset-' + slug + '-' + SUF[role] + ')'; }
	function parse(role, v) {
		var m = role === 'family' ? /^var\(--wee-font-([a-z0-9-]+)\)$/.exec(v) : new RegExp('^var\\(--wee-fontset-([a-z0-9-]+)-' + SUF[role] + '\\)$').exec(v);
		return m ? m[1] : '';
	}
	function fire(el) {
		['input', 'change'].forEach(function (n) { var e = document.createEvent('Event'); e.initEvent(n, true, true); el.dispatchEvent(e); });
	}
	function mk(tag, cls, text) { var n = document.createElement(tag); if (cls) { n.className = cls; } if (text) { n.textContent = text; } return n; }

	document.querySelectorAll('.weeo-typo[data-sets]').forEach(function (box) {
		if (box.closest('.weeo-tsets')) { return; }
		var sets, parts;
		try { sets = JSON.parse(box.getAttribute('data-sets')) || []; parts = JSON.parse(box.getAttribute('data-parts')) || {}; } catch (e) { return; }
		if (!sets.length) { return; }
		var grid = box.querySelector('.weeo-typo__grid');
		var roles = {};
		['family', 'variant', 'size', 'line_height', 'spacing'].forEach(function (role) {
			if (!parts[role]) { return; }
			var input = document.querySelector('[name="' + parts[role] + '"]');
			var cell = input && input.closest('.weeo-typo__cell');
			if (!cell || !grid.contains(cell) || (input.tagName === 'INPUT' && input.type !== 'text')) { return; }
			roles[role] = { input: input, cell: cell, chip: null, globe: null, set: '' };
		});
		var keys = Object.keys(roles);
		if (!keys.length) { return; }
		var silent = false;

		function find(slug) { for (var i = 0; i < sets.length; i++) { if (sets[i].slug === slug) { return sets[i]; } } return null; }
		function setValue(input, v) {
			if (input.tagName === 'SELECT') {
				var has = false;
				Array.prototype.forEach.call(input.options, function (o) { if (o.value === v) { has = true; } });
				if (!has) { var o = mk('option'); o.value = v; o.textContent = v; input.appendChild(o); }
			}
			silent = true;
			input.value = v;
			fire(input);
			silent = false;
		}
		function paintState(role) {
			var r = roles[role];
			var s = r.set ? find(r.set) : null;
			r.cell.classList.toggle('is-linked', !!r.set);
			if (r.globe) { r.globe.classList.toggle('active', !!r.set); r.globe.setAttribute('aria-pressed', r.set ? 'true' : 'false'); }
			if (r.chip && r.chip.parentNode) { r.chip.parentNode.removeChild(r.chip); r.chip = null; }
			if (!r.set) { return; }
			var shown = s ? (s.val[role] || s.label) : r.set;
			r.chip = mk('button', 'weeo-typo__chip', shown);
			r.chip.type = 'button';
			r.chip.title = s ? s.label : r.set;
			r.chip.addEventListener('click', function () { detach(role); });
			r.cell.insertBefore(r.chip, r.cell.children[1] || null);
		}
		function link(role, slug) {
			var r = roles[role];
			if (!r) { return; }
			r.set = slug;
			setValue(r.input, ref(slug, role));
			paintState(role);
		}
		function detach(role) {
			var r = roles[role];
			var s = r.set ? find(r.set) : null;
			r.set = '';
			setValue(r.input, s ? (s.val[role] || '') : '');
			paintState(role);
		}

		var picker = mk('div', 'weeo-typo__picker');
		picker.hidden = true;
		var bar = mk('div', 'weeo-typo__pbar');
		bar.appendChild(mk('span', 'weeo-typo__ptitle', t('title', 'Global Typography')));
		var cog = mk('button', 'weeo-typo__pcog', '\u2699');
		cog.type = 'button';
		cog.setAttribute('aria-label', t('edit', 'Edit Typography Sets'));
		var shut = mk('button', 'weeo-typo__pclose', '\u00d7');
		shut.type = 'button';
		shut.setAttribute('aria-label', t('close', 'Close'));
		bar.appendChild(cog);
		bar.appendChild(shut);
		picker.appendChild(bar);
		var list = mk('div', 'weeo-typo__plist');
		sets.forEach(function (s) {
			var b = mk('button', 'weeo-typo__popt', s.label);
			b.type = 'button';
			b.addEventListener('click', function () {
				if (target) { link(target, s.slug); } else { keys.forEach(function (k) { link(k, s.slug); }); }
				closePicker();
			});
			list.appendChild(b);
		});
		picker.appendChild(list);
		var target = '';
		var opener = null;
		function closePicker() { picker.hidden = true; box.classList.remove('is-selecting-global'); if (opener) { opener.setAttribute('aria-expanded', 'false'); opener = null; } }
		function openPicker(role, from) {
			if (!picker.hidden && target === role) { closePicker(); return; }
			closePicker();
			target = role;
			opener = from;
			from.setAttribute('aria-expanded', 'true');
			cog.hidden = !document.querySelector('.weeo-tsets');
			picker.hidden = false;
			box.classList.add('is-selecting-global');
		}
		shut.addEventListener('click', closePicker);
		cog.addEventListener('click', function () { var s = document.querySelector('.weeo-tsets'); closePicker(); if (s && s.scrollIntoView) { s.scrollIntoView(); } });
		document.addEventListener('click', function (e) { if (!picker.hidden && !box.contains(e.target)) { closePicker(); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !picker.hidden) { closePicker(); } });

		var quick = mk('button', 'weeo-typo__quick');
		quick.type = 'button';
		quick.innerHTML = GLOBE;
		quick.setAttribute('aria-label', t('title', 'Global Typography'));
		quick.setAttribute('aria-expanded', 'false');
		quick.addEventListener('click', function () { openPicker('', quick); });

		keys.forEach(function (role) {
			var r = roles[role];
			r.input.addEventListener('input', function () { if (!silent && r.set) { r.set = ''; paintState(role); } });
			if (PART_GLOBE[role]) {
				r.globe = mk('button', 'weeo-typo__pglobe');
				r.globe.type = 'button';
				r.globe.innerHTML = GLOBE;
				r.globe.setAttribute('aria-label', t('title', 'Global Typography'));
				r.globe.setAttribute('aria-expanded', 'false');
				r.globe.addEventListener('click', function () { openPicker(role, r.globe); });
				r.cell.appendChild(r.globe);
			}
			r.set = parse(role, r.input.value || '');
			paintState(role);
		});

		box.classList.add('weeo-typo--linkable');
		box.insertBefore(quick, box.firstChild);
		box.insertBefore(picker, grid);
	});
})();

/* avada-typography v1: typography sets list, multi-select chips, Custom Fonts repeater. */
(function () {
	'use strict';
	document.querySelectorAll('.weeo-tsets__head').forEach(function (head) {
		head.addEventListener('click', function () {
			var body = head.nextElementSibling;
			var open = head.getAttribute('aria-expanded') !== 'true';
			head.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (body) { body.hidden = !open; }
		});
	});

	document.querySelectorAll('[data-weeo-multi]').forEach(function (box) {
		var input = box.querySelector('input[type=hidden]');
		var chips = box.querySelector('.weeo-multi__chips');
		var add = box.querySelector('.weeo-multi__add');
		function sync() {
			var vals = [];
			chips.querySelectorAll('li').forEach(function (li) { vals.push(li.getAttribute('data-value')); });
			input.value = vals.join(',');
			Array.prototype.forEach.call(add.options, function (o) { if (o.value) { o.hidden = o.disabled = vals.indexOf(o.value) !== -1; } });
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		function chip(value, label) {
			var li = document.createElement('li');
			li.setAttribute('data-value', value);
			var x = document.createElement('button');
			x.type = 'button';
			x.className = 'weeo-multi__x';
			x.setAttribute('aria-label', 'Remove');
			x.textContent = '\u00d7';
			li.appendChild(x);
			li.appendChild(document.createTextNode(label));
			chips.appendChild(li);
		}
		chips.addEventListener('click', function (e) {
			var x = e.target.closest('.weeo-multi__x');
			if (x) { x.parentNode.parentNode.removeChild(x.parentNode); sync(); }
		});
		add.addEventListener('change', function () {
			var o = add.options[add.selectedIndex];
			if (o && o.value) { chip(o.value, o.textContent); }
			add.selectedIndex = 0;
			sync();
		});
	});

	document.querySelectorAll('[data-weeo-fonts]').forEach(function (box) {
		var input = box.querySelector('input[type=hidden]');
		var list = box.querySelector('.weeo-fonts__list');
		var t = {};
		try { t = JSON.parse(box.getAttribute('data-i18n')) || {}; } catch (e) { t = {}; }
		var FILES = ['woff2', 'woff', 'ttf', 'eot', 'svg'];
		var data = [];
		try { data = JSON.parse(input.value || '[]') || []; } catch (e) { data = []; }
		if (!data.length) { data.push({}); }
		function save() {
			var out = [];
			list.querySelectorAll('.weeo-fonts__item').forEach(function (item) {
				var row = { name: item.querySelector('[data-k=name]').value, weight: item.querySelector('[data-k=weight]').value, style: item.querySelector('[data-k=style]').value };
				FILES.forEach(function (k) { row[k] = item.querySelector('[data-k=' + k + ']').value; });
				out.push(row);
			});
			input.value = JSON.stringify(out);
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		function el(tag, attrs, text) {
			var n = document.createElement(tag);
			Object.keys(attrs || {}).forEach(function (a) { n.setAttribute(a, attrs[a]); });
			if (text) { n.textContent = text; }
			return n;
		}
		function item(row) {
			var it = el('div', { 'class': 'weeo-fonts__item' });
			var bar = el('div', { 'class': 'weeo-fonts__bar' }, row.name || '--');
			var body = el('div', { 'class': 'weeo-fonts__body' });
			body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.name || 'Font Name'));
			var name = el('input', { type: 'text', 'data-k': 'name' });
			name.value = row.name || '';
			name.addEventListener('input', function () { bar.textContent = name.value || '--'; });
			body.appendChild(name);
			body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.weight || 'Font Weight'));
			var w = el('select', { 'data-k': 'weight' });
			w.appendChild(el('option', { value: '' }, ''));
			Object.keys(t.weights || {}).forEach(function (k) { var o = el('option', { value: k }, t.weights[k]); if (String(row.weight) === k) { o.selected = true; } w.appendChild(o); });
			body.appendChild(w);
			body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.style || 'Font Style'));
			var st = el('select', { 'data-k': 'style' });
			[['', ''], ['normal', t.normal || 'Normal'], ['italic', t.italic || 'Italic']].forEach(function (p) { var o = el('option', { value: p[0] }, p[1]); if ((row.style || '') === p[0]) { o.selected = true; } st.appendChild(o); });
			body.appendChild(st);
			FILES.forEach(function (k) {
				var line = el('div', { 'class': 'weeo-fonts__file' });
				line.appendChild(el('span', {}, k.toUpperCase()));
				var f = el('input', { type: 'text', 'data-k': k, readonly: 'readonly' });
				f.value = row[k] || '';
				line.appendChild(f);
				var up = el('button', { type: 'button', 'class': 'button weeo-fonts__up', 'aria-label': (t.upload || 'Upload') + ' ' + k }, '\u2191');
				var rm = el('button', { type: 'button', 'class': 'button weeo-fonts__rm', 'aria-label': (t.remove || 'Remove') + ' ' + k }, '\u00d7');
				up.addEventListener('click', function () {
					if (!window.wp || !wp.media) { return; }
					var frame = wp.media({ multiple: false });
					frame.on('select', function () { f.value = frame.state().get('selection').first().toJSON().url; save(); });
					frame.open();
				});
				rm.addEventListener('click', function () { f.value = ''; save(); });
				line.appendChild(up);
				line.appendChild(rm);
				body.appendChild(line);
			});
			var del = el('button', { type: 'button', 'class': 'button weeo-fonts__del' }, t['delete'] || 'Delete');
			del.addEventListener('click', function () { it.parentNode.removeChild(it); save(); });
			body.appendChild(del);
			it.appendChild(bar);
			it.appendChild(body);
			it.addEventListener('input', save);
			it.addEventListener('change', save);
			list.appendChild(it);
		}
		data.forEach(item);
		box.querySelector('.weeo-fonts__add').addEventListener('click', function () { item({}); save(); });
	});
	/* avada-socials v1: Social Media Icons repeater. */
	document.querySelectorAll('[data-weeo-socials]').forEach(function (box) {
		var input = box.querySelector('input[type=hidden]');
		var list = box.querySelector('.weeo-fonts__list');
		var t = {};
		try { t = JSON.parse(box.getAttribute('data-i18n')) || {}; } catch (e) { t = {}; }
		var nets = t.networks || {};
		var data = [];
		try { data = JSON.parse(input.value || '[]') || []; } catch (e) { data = []; }
		function save() {
			var out = [];
			list.querySelectorAll('.weeo-fonts__item').forEach(function (item) {
				out.push({ icon: item.querySelector('[data-k=icon]').value, url: item.querySelector('[data-k=url]').value, title: item.querySelector('[data-k=title]').value, image: item.querySelector('[data-k=image]').value });
			});
			input.value = JSON.stringify(out);
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		function el(tag, attrs, text) {
			var n = document.createElement(tag);
			Object.keys(attrs || {}).forEach(function (a) { n.setAttribute(a, attrs[a]); });
			if (text) { n.textContent = text; }
			return n;
		}
		function item(row) {
			var it = el('div', { 'class': 'weeo-fonts__item weeo-socials__item' });
			var bar = el('div', { 'class': 'weeo-fonts__bar' });
			var body = el('div', { 'class': 'weeo-fonts__body' });
			var custom = el('div', { 'class': 'weeo-socials__custom' });
			body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.network || 'Social Network'));
			var sel = el('select', { 'data-k': 'icon' });
			sel.appendChild(el('option', { value: '' }, ''));
			Object.keys(nets).forEach(function (k) { var o = el('option', { value: k }, nets[k]); if ((row.icon || '') === k) { o.selected = true; } sel.appendChild(o); });
			body.appendChild(sel);
			body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.link || 'Custom Link'));
			var url = el('input', { type: 'text', 'data-k': 'url' });
			url.value = row.url || '';
			body.appendChild(url);
			custom.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.title || 'Custom Icon Title'));
			var title = el('input', { type: 'text', 'data-k': 'title' });
			title.value = row.title || '';
			custom.appendChild(title);
			custom.appendChild(el('label', { 'class': 'weeo-fonts__label' }, t.image || 'Choose the image you want to use as icon'));
			var line = el('div', { 'class': 'weeo-fonts__file' });
			var img = el('input', { type: 'text', 'data-k': 'image', readonly: 'readonly' });
			img.value = row.image || '';
			var up = el('button', { type: 'button', 'class': 'button weeo-fonts__up', 'aria-label': t.upload || 'Upload' }, '↑');
			var rm = el('button', { type: 'button', 'class': 'button weeo-fonts__rm', 'aria-label': t.remove || 'Remove' }, '×');
			up.addEventListener('click', function () {
				if (!window.wp || !wp.media) { return; }
				var frame = wp.media({ multiple: false, library: { type: 'image' } });
				frame.on('select', function () { img.value = frame.state().get('selection').first().toJSON().url; save(); });
				frame.open();
			});
			rm.addEventListener('click', function () { img.value = ''; save(); });
			line.appendChild(img);
			line.appendChild(up);
			line.appendChild(rm);
			custom.appendChild(line);
			body.appendChild(custom);
			function sync() {
				var lbl = sel.value === 'custom' && title.value ? title.value : (nets[sel.value] || '--');
				bar.textContent = lbl;
				custom.hidden = sel.value !== 'custom';
			}
			sel.addEventListener('change', sync);
			title.addEventListener('input', sync);
			sync();
			var del = el('button', { type: 'button', 'class': 'button weeo-fonts__del' }, t['delete'] || 'Delete');
			del.addEventListener('click', function () { it.parentNode.removeChild(it); save(); });
			body.appendChild(del);
			bar.addEventListener('click', function () { body.hidden = !body.hidden; });
			it.appendChild(bar);
			it.appendChild(body);
			it.addEventListener('input', save);
			it.addEventListener('change', save);
			list.appendChild(it);
		}
		data.forEach(item);
		box.querySelector('.weeo-fonts__add').addEventListener('click', function () { item({}); save(); });
	});
})();

/* avada-forms v1: Reset HubSpot / Mailchimp cache buttons (patch 281). */
(function () {
	'use strict';
	document.addEventListener('click', function (e) {
		var b = e.target && e.target.closest ? e.target.closest('[data-weeo-reset]') : null;
		if (!b) { return; }
		e.preventDefault();
		var label = b.textContent;
		var fd = new FormData();
		fd.append('action', 'weelloow_reset_cache');
		fd.append('which', b.getAttribute('data-weeo-reset'));
		fd.append('_ajax_nonce', b.getAttribute('data-nonce') || '');
		b.disabled = true;
		fetch(window.ajaxurl || 'admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (j) { b.textContent = j && j.success ? '\u2713 ' + label : (j && typeof j.data === 'string' && j.data ? '\u2717 ' + j.data : label); }) /* reset-note v2 */
			.catch(function () { b.textContent = label; })
			.then(function () { b.disabled = false; setTimeout(function () { b.textContent = label; }, 2500); });
	});
})();

/* avada-rows v1: generic repeater (consent categories, code snippets). Patch 283. */
(function () {
	'use strict';
	document.querySelectorAll('[data-weeo-rows]').forEach(function (box) {
		var input = box.querySelector('input[type=hidden]');
		var list = box.querySelector('.weeo-fonts__list');
		var cols = [];
		var t = {};
		var data = [];
		try { cols = JSON.parse(box.getAttribute('data-cols')) || []; } catch (e) { cols = []; }
		try { t = JSON.parse(box.getAttribute('data-i18n')) || {}; } catch (e) { t = {}; }
		try { data = JSON.parse(input.value || '[]') || []; } catch (e) { data = []; }
		var titleKey = box.getAttribute('data-title') || '';
		function el(tag, attrs, text) {
			var n = document.createElement(tag);
			Object.keys(attrs || {}).forEach(function (a) { n.setAttribute(a, attrs[a]); });
			if (text) { n.textContent = text; }
			return n;
		}
		function read(item) {
			var row = {};
			cols.forEach(function (c) {
				var f = item.querySelector('[data-k="' + c.k + '"]');
				if (!f) { return; }
				row[c.k] = c.t === 'toggle' ? (f.getAttribute('aria-checked') === 'true' ? '1' : '0') : f.value;
			});
			return row;
		}
		function save() {
			var out = [];
			list.querySelectorAll('.weeo-fonts__item').forEach(function (item) { out.push(read(item)); });
			input.value = JSON.stringify(out);
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		function label(item) {
			var row = read(item);
			var bar = item.querySelector('.weeo-fonts__bar');
			var txt = titleKey && row[titleKey] ? row[titleKey] : '';
			if (!txt) {
				var first = cols[0];
				if (first && first.t === 'select' && first.c) { txt = first.c[row[first.k]] || ''; } else if (first) { txt = row[first.k] || ''; }
			}
			bar.textContent = txt || '--';
		}
		function item(row) {
			var it = el('div', { 'class': 'weeo-fonts__item weeo-rows__item' });
			var bar = el('button', { type: 'button', 'class': 'weeo-fonts__bar weeo-rows__bar', 'aria-expanded': 'false' });
			var body = el('div', { 'class': 'weeo-fonts__body' });
			body.hidden = true;
			bar.addEventListener('click', function () { body.hidden = !body.hidden; bar.setAttribute('aria-expanded', body.hidden ? 'false' : 'true'); });
			cols.forEach(function (c) {
				var v = row[c.k] === undefined ? (c.d || '') : String(row[c.k]);
				body.appendChild(el('label', { 'class': 'weeo-fonts__label' }, c.l));
				var f;
				if (c.t === 'select') {
					f = el('select', { 'data-k': c.k });
					f.appendChild(el('option', { value: '' }, ''));
					Object.keys(c.c || {}).forEach(function (key) { var o = el('option', { value: key }, c.c[key]); if (v === key) { o.selected = true; } f.appendChild(o); });
				} else if (c.t === 'textarea' || c.t === 'code') {
					f = el('textarea', { 'data-k': c.k, rows: c.t === 'code' ? '6' : '3', spellcheck: 'false' });
					if (c.t === 'code') { f.className = 'code'; }
					f.value = v;
				} else if (c.t === 'toggle') {
					f = el('button', { type: 'button', 'class': 'wee-switch', role: 'switch', 'aria-checked': v === '1' ? 'true' : 'false', 'aria-label': c.l, 'data-k': c.k });
					f.appendChild(el('span', { 'class': 'wee-switch__thumb' }));
					f.addEventListener('click', function () { f.setAttribute('aria-checked', f.getAttribute('aria-checked') === 'true' ? 'false' : 'true'); label(it); save(); });
				} else if (c.t === 'font') { /* wee-patch-431 */
					f = el('input', { type: 'text', 'data-k': c.k, 'class': 'weeo-fontpick', autocomplete: 'off', spellcheck: 'false', role: 'combobox', 'aria-autocomplete': 'list', 'aria-expanded': 'false' });
					f.value = v;
				} else {
					f = el('input', { type: 'text', 'data-k': c.k });
					f.value = v;
				}
				body.appendChild(f);
			});
			var del = el('button', { type: 'button', 'class': 'button weeo-fonts__del' }, t['delete'] || 'Delete');
			del.addEventListener('click', function () { it.parentNode.removeChild(it); save(); });
			body.appendChild(del);
			it.appendChild(bar);
			it.appendChild(body);
			it.addEventListener('input', function () { label(it); save(); });
			it.addEventListener('change', function () { label(it); save(); });
			list.appendChild(it);
			label(it);
			return it;
		}
		data.forEach(item);
		box.querySelector('.weeo-fonts__add').addEventListener('click', function () {
			var it = item({});
			it.querySelector('.weeo-fonts__body').hidden = false;
			save();
		});
	});
})();

/* import-export v2: Avada-style Import / Export buttons */
(function () {
	'use strict';
	var box = document.querySelector('[data-weeo-ie]');
	if (!box) { return; }
	var action = box.querySelector('.weeo-ie__action');
	function show(which) {
		[].forEach.call(box.querySelectorAll('[data-weeo-ie-box]'), function (b) {
			var on = b.getAttribute('data-weeo-ie-box') === which;
			b.hidden = !on;
			if (!on) { b.querySelector('textarea').value = ''; }
		});
		action.hidden = false;
		var ta = box.querySelector('[data-weeo-ie-box="' + which + '"] textarea');
		if (ta) { ta.focus(); }
	}
	[].forEach.call(box.querySelectorAll('[data-weeo-ie-show]'), function (btn) {
		btn.addEventListener('click', function () { show(btn.getAttribute('data-weeo-ie-show')); });
	});
	var file = box.querySelector('[data-weeo-ie-file]');
	if (file && window.FileReader) {
		file.addEventListener('change', function () {
			var f = file.files && file.files[0];
			if (!f) { return; }
			var r = new FileReader();
			r.onload = function () { box.querySelector('#weeo-import').value = String(r.result || ''); };
			r.readAsText(f);
		});
	}
	function copyText(ta, btn) {
		ta.hidden = false;
		ta.focus();
		ta.select();
		var label = btn.getAttribute('data-label') || btn.textContent;
		btn.setAttribute('data-label', label);
		function done() {
			btn.textContent = '✓ ' + label;
			setTimeout(function () { btn.textContent = label; }, 2000);
		}
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(ta.value).then(done, function () { try { document.execCommand('copy'); done(); } catch (e) {} });
		} else {
			try { document.execCommand('copy'); done(); } catch (e) {}
		}
	}
	[].forEach.call(box.querySelectorAll('[data-weeo-ie-copy]'), function (btn) {
		btn.addEventListener('click', function () {
			var which = btn.getAttribute('data-weeo-ie-copy');
			[].forEach.call(box.querySelectorAll('[data-weeo-ie-out]'), function (t) { t.hidden = t.getAttribute('data-weeo-ie-out') !== which; });
			copyText(box.querySelector('[data-weeo-ie-out="' + which + '"]'), btn);
		});
	});
})();

/* wee-patch-431: font picker (Standard / Custom / Google) for font fields and font columns of rows. */
(function () {
	'use strict';
	var data = window.weeoFonts || { standard: [], custom: [], google: [] };
	var list = null;
	var current = null;
	var active = -1;
	var MAX = 80;
	var LABELS = { standard: 'Standard Fonts', custom: 'Custom Fonts', google: 'Google Fonts' };

	function ensure() {
		if (list) { return list; }
		list = document.createElement('div');
		list.className = 'weeo-fontpick__list';
		list.setAttribute('role', 'listbox');
		list.hidden = true;
		document.body.appendChild(list);
		list.addEventListener('mousedown', function (e) {
			var b = e.target.closest('[data-v]');
			if (b) { e.preventDefault(); choose(b.getAttribute('data-v')); }
		});
		return list;
	}
	function items(q) {
		var out = [];
		var needle = q.toLowerCase().replace(/['"]/g, '');
		['custom', 'standard', 'google'].forEach(function (g) {
			var shown = 0;
			(data[g] || []).forEach(function (name) {
				if (shown >= MAX) { return; }
				if (needle && name.toLowerCase().replace(/['"]/g, '').indexOf(needle) === -1) { return; }
				shown++;
				out.push({ g: g, v: name });
			});
		});
		return out;
	}
	function render() {
		if (!current) { return; }
		var box = ensure();
		var rows = items(current.value);
		box.textContent = '';
		var last = '';
		rows.forEach(function (r, i) {
			if (r.g !== last) {
				var h = document.createElement('div');
				h.className = 'weeo-fontpick__group';
				h.textContent = LABELS[r.g];
				box.appendChild(h);
				last = r.g;
			}
			var b = document.createElement('div');
			b.className = 'weeo-fontpick__item' + (i === active ? ' is-active' : '');
			b.setAttribute('role', 'option');
			b.setAttribute('data-v', r.v);
			b.setAttribute('data-i', String(i));
			b.textContent = r.v;
			if (r.g === 'google') { b.style.fontFamily = 'inherit'; }
			box.appendChild(b);
		});
		if (!rows.length) {
			var n = document.createElement('div');
			n.className = 'weeo-fontpick__group';
			n.textContent = 'No match: the typed value is kept as a custom font stack.';
			box.appendChild(n);
		}
		box.hidden = false;
		var r2 = current.getBoundingClientRect();
		box.style.left = (r2.left + window.pageXOffset) + 'px';
		box.style.top = (r2.bottom + window.pageYOffset + 2) + 'px';
		box.style.minWidth = Math.max(r2.width, 260) + 'px';
		current.setAttribute('aria-expanded', 'true');
	}
	function close() {
		if (list) { list.hidden = true; }
		if (current) { current.setAttribute('aria-expanded', 'false'); }
		current = null;
		active = -1;
	}
	function choose(v) {
		if (!current) { return; }
		var el = current;
		el.value = v;
		close();
		el.dispatchEvent(new Event('input', { bubbles: true }));
		el.dispatchEvent(new Event('change', { bubbles: true }));
	}
	document.addEventListener('focusin', function (e) {
		var t = e.target;
		if (t && t.classList && t.classList.contains('weeo-fontpick')) { current = t; active = -1; render(); }
	});
	document.addEventListener('input', function (e) {
		var t = e.target;
		if (t && t === current) { active = -1; render(); }
	});
	document.addEventListener('keydown', function (e) {
		if (!current || !list || list.hidden) { return; }
		var opts = list.querySelectorAll('.weeo-fontpick__item');
		if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
			e.preventDefault();
			active = Math.max(0, Math.min(opts.length - 1, active + (e.key === 'ArrowDown' ? 1 : -1)));
			[].forEach.call(opts, function (o, i) { o.classList.toggle('is-active', i === active); });
			if (opts[active]) { opts[active].scrollIntoView({ block: 'nearest' }); }
		} else if (e.key === 'Enter' && active >= 0 && opts[active]) {
			e.preventDefault();
			choose(opts[active].getAttribute('data-v'));
		} else if (e.key === 'Escape') {
			close();
		} else if (e.key === 'Tab') {
			close();
		}
	});
	document.addEventListener('mousedown', function (e) {
		if (current && e.target !== current && !(list && list.contains(e.target))) { close(); }
	});
	window.addEventListener('resize', close);
})();
