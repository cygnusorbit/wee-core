(function () {
	'use strict';
	function q(r, s) { return Array.prototype.slice.call(r.querySelectorAll(s)); }
	function init(root) {
		function fields() { return q(root, '[name^="weelloow_po["]'); }
		function values() {
			var o = {};
			fields().forEach(function (el) { if (el.value !== '') { o[el.name.slice(12, -1)] = el.value; } });
			return o;
		}
		function refresh() {
			q(root, '.wee-po__seg').forEach(function (seg) {
				var cur = seg.querySelector('input').value, def = seg.getAttribute('data-def') || '';
				q(seg, 'button').forEach(function (b) {
					var v = b.getAttribute('data-v'), on = cur === '' ? v === def : v === cur;
					b.classList.toggle('is-on', on); b.setAttribute('aria-checked', on ? 'true' : 'false');
				});
			});
			q(root, '.wee-po__color').forEach(function (box) {
				var hex = box.querySelector('.wee-po__hex'), pick = box.querySelector('[data-wee-po-color]');
				if (/^#[0-9a-f]{6}$/i.test(hex.value)) { pick.value = hex.value; }
				var rs = box.parentNode.querySelector('.wee-po__reset');
				if (rs) { rs.style.display = hex.value === '' ? 'none' : ''; }
			});
			q(root, '.wee-po__ta').forEach(function (box) {
			var ta = box.querySelector('textarea'), c = box.querySelector('.wee-po__count'), max = box.getAttribute('data-max');
			function upd() { c.textContent = ta.value.length + ' / ' + max; }
			ta.addEventListener('input', upd); upd();
		});
		q(root, '.wee-po__sw').forEach(function (sw) {
				var on = sw.querySelector('input').value === 'yes', b = sw.querySelector('.wee-po__switch');
				b.classList.toggle('is-on', on); b.setAttribute('aria-checked', on ? 'true' : 'false');
			});
			q(root, '.wee-po__dims').forEach(function (d) {
				var ins = q(d, '[data-wee-po-dim]'), p = d.querySelector('input[type=hidden]').value.split('|');
				ins[0].value = p[0] || ''; ins[1].value = p[1] || '';
			});
			q(root, '.wee-po__vis').forEach(function (v) {
				var val = v.querySelector('input[type=hidden]').value, on = val === '' ? ['small', 'medium', 'large'] : val.split(',');
				q(v, '.wee-po__switch').forEach(function (s) {
					var c = on.indexOf(s.getAttribute('data-v')) > -1;
					s.classList.toggle('is-on', c); s.setAttribute('aria-checked', c ? 'true' : 'false');
				});
			});
		}
		q(root, '.wee-po__tab').forEach(function (tab) {
			tab.addEventListener('click', function () {
				q(root, '.wee-po__tab').forEach(function (t) { var on = t === tab; t.classList.toggle('is-active', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); });
				q(root, '.wee-po__panel').forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-panel') === tab.getAttribute('data-tab')); });
			});
		});
		q(root, '.wee-po__seg').forEach(function (seg) {
			q(seg, 'button').forEach(function (b) {
				b.addEventListener('click', function () {
					var v = b.getAttribute('data-v'), def = seg.getAttribute('data-def') || '';
					seg.querySelector('input').value = v === def ? '' : v;
					refresh();
				});
			});
		});
		q(root, '.wee-po__color').forEach(function (box) {
			var pick = box.querySelector('[data-wee-po-color]'), hex = box.querySelector('.wee-po__hex');
			pick.addEventListener('input', function () { hex.value = pick.value; refresh(); });
			hex.addEventListener('input', refresh);
			box.parentNode.querySelector('[data-wee-po-clear]').addEventListener('click', function (e) { e.preventDefault(); hex.value = ''; refresh(); });
		});
		q(root, '.wee-po__dims').forEach(function (d) {
			var ins = q(d, '[data-wee-po-dim]'), hid = d.querySelector('input[type=hidden]');
			ins.forEach(function (i) { i.addEventListener('input', function () { hid.value = (ins[0].value || ins[1].value) ? ins[0].value + '|' + ins[1].value : ''; }); });
		});
		q(root, '.wee-po__vis').forEach(function (v) {
			var hid = v.querySelector('input[type=hidden]');
			q(v, '.wee-po__switch').forEach(function (s) {
				s.addEventListener('click', function () {
					s.classList.toggle('is-on');
					var on = q(v, '.wee-po__switch.is-on').map(function (x) { return x.getAttribute('data-v'); });
					hid.value = on.length === 3 ? '' : on.join(',');
					refresh();
				});
			});
		});
		q(root, '.wee-po__sw').forEach(function (sw) {
			var hid = sw.querySelector('input'), btn = sw.querySelector('.wee-po__switch');
			btn.addEventListener('click', function () { var on = !btn.classList.contains('is-on'); hid.value = on ? 'yes' : ''; refresh(); });
		});
		q(root, '.wee-po__image').forEach(function (box) {
			var url = box.querySelector('input'), frame;
			box.querySelector('[data-wee-po-media]').addEventListener('click', function () {
				if (!window.wp || !wp.media) { return; }
				frame = frame || wp.media({ title: 'Choose image', multiple: false, library: { type: 'image' } });
				frame.off('select').on('select', function () { url.value = frame.state().get('selection').first().toJSON().url; });
				frame.open();
			});
		});
		function setAll(o) {
			fields().forEach(function (el) { var k = el.name.slice(12, -1); el.value = Object.prototype.hasOwnProperty.call(o, k) ? o[k] : ''; });
			refresh();
		}
		function ajax(data, cb) {
			var fd = new FormData(); fd.append('action', 'weelloow_po_sets'); fd.append('nonce', window.weelloowPO.nonce);
			Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
			fetch(window.weelloowPO.ajax, { method: 'POST', credentials: 'same-origin', body: fd }).then(function (r) { return r.json(); }).then(cb);
		}
		var sets = root.querySelector('[data-wee-po-sets]');
		function fillNames(names) {
			if (!sets) { return; }
			var first = sets.options[0] ? sets.options[0].textContent : '';
			sets.innerHTML = '';
			var o0 = document.createElement('option'); o0.value = ''; o0.textContent = first; sets.appendChild(o0);
			names.forEach(function (n) { var o = document.createElement('option'); o.value = n; o.textContent = n; sets.appendChild(o); });
		}
		var exp = root.querySelector('[data-wee-po-export]');
		if (exp) { exp.addEventListener('click', function () { var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([JSON.stringify(values(), null, 2)], { type: 'application/json' })); a.download = 'page-options-' + root.getAttribute('data-post') + '.json'; document.body.appendChild(a); a.click(); a.remove(); }); }
		var imp = root.querySelector('[data-wee-po-import]'), file = root.querySelector('[data-wee-po-file]');
		if (imp) { imp.addEventListener('click', function () { if (!file.files[0]) { return; } var r = new FileReader(); r.onload = function () { try { var o = JSON.parse(r.result); if (o && typeof o === 'object') { setAll(o); } } catch (e) { /* not JSON */ } }; r.readAsText(file.files[0]); }); }
		var save = root.querySelector('[data-wee-po-saveset]');
		if (save) { save.addEventListener('click', function () { var n = root.querySelector('[data-wee-po-setname]').value.trim(); if (!n) { return; } ajax({ do: 'save', name: n, values: JSON.stringify(values()) }, function (r) { if (r.success) { fillNames(r.data.names); } }); }); }
		var load = root.querySelector('[data-wee-po-loadset]'), del = root.querySelector('[data-wee-po-delset]');
		if (load) { load.addEventListener('click', function () { if (!sets.value) { return; } ajax({ do: 'load', name: sets.value }, function (r) { if (r.success) { setAll(r.data.values || {}); } }); }); }
		if (del) { del.addEventListener('click', function () { if (!sets.value) { return; } ajax({ do: 'delete', name: sets.value }, function (r) { if (r.success) { fillNames(r.data.names); } }); }); }
		refresh();
	}
	document.querySelectorAll('[data-wee-po]').forEach(init);
	// wee-patch-1308: the editor's "Page Options" link lands on the box, opened.
	if (window.location.hash === '#weelloow_page_options') {
		window.addEventListener('load', function () {
			var box = document.getElementById('weelloow_page_options');
			if (box) { box.classList.remove('closed'); setTimeout(function () { box.scrollIntoView(); window.scrollBy(0, -40); }, 300); }
		});
	}
})();
