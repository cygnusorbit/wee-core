/**
 * WeellooW Google map (patch 281): Avada contact-page map on the Google Maps JavaScript API.
 * Each .weelloow-gmap[data-map] holds its settings as JSON. Loaded with the API callback.
 */
(function () {
	'use strict';

	var THEME = [
		{ featureType: 'water', elementType: 'geometry', stylers: [{ color: '#d6e4f0' }] },
		{ featureType: 'landscape', elementType: 'geometry', stylers: [{ color: '#f3f4f6' }] },
		{ featureType: 'road', elementType: 'geometry', stylers: [{ color: '#ffffff' }] },
		{ featureType: 'road', elementType: 'labels.text.fill', stylers: [{ color: '#6b7280' }] },
		{ featureType: 'poi', elementType: 'geometry', stylers: [{ color: '#e5e7eb' }] },
		{ featureType: 'poi', elementType: 'labels', stylers: [{ visibility: 'off' }] },
		{ featureType: 'transit', stylers: [{ visibility: 'off' }] },
		{ featureType: 'administrative', elementType: 'labels.text.fill', stylers: [{ color: '#374151' }] }
	];

	function overlayStyles(hex) {
		return [
			{ stylers: [{ hue: hex }, { saturation: -20 }] },
			{ featureType: 'road', elementType: 'geometry', stylers: [{ lightness: 100 }, { visibility: 'simplified' }] },
			{ featureType: 'road', elementType: 'labels', stylers: [{ visibility: 'off' }] }
		];
	}

	function render(el) {
		var cfg;
		try { cfg = JSON.parse(el.getAttribute('data-map')); } catch (e) { return; }
		if (!cfg || !cfg.addresses || !cfg.addresses.length || !window.google || !google.maps) { return; }
		var opts = {
			zoom: cfg.zoom,
			mapTypeId: cfg.type || 'roadmap',
			scaleControl: !!cfg.scale,
			zoomControl: !!cfg.zoomControl,
			gestureHandling: cfg.scrollwheel ? 'greedy' : 'cooperative',
			scrollwheel: !!cfg.scrollwheel,
			streetViewControl: false,
			mapTypeControl: false
		};
		if (cfg.styling === 'theme') { opts.styles = THEME; }
		if (cfg.styling === 'custom' && cfg.overlay) { opts.styles = overlayStyles(cfg.overlay); }
		var map = new google.maps.Map(el, opts);
		var bounds = new google.maps.LatLngBounds();
		var geocoder = new google.maps.Geocoder();
		var open = null;
		var done = 0;

		function infobox(i, addr) {
			var text = (cfg.infoContent && cfg.infoContent[i] !== undefined && cfg.infoContent[i] !== '') ? cfg.infoContent[i] : (cfg.infoContent && cfg.infoContent.length === 1 ? cfg.infoContent[0] : addr);
			var div = document.createElement('div');
			div.className = 'weelloow-gmap__info' + (cfg.infobox === 'custom' ? ' weelloow-gmap__info--custom' : '');
			div.textContent = text;
			if (cfg.infobox === 'custom') {
				if (cfg.infoBg) { div.style.background = cfg.infoBg; }
				if (cfg.infoColor) { div.style.color = cfg.infoColor; }
			}
			return div;
		}

		function place(i, addr, pos) {
			bounds.extend(pos);
			done++;
			if (cfg.addresses.length > 1 && done === cfg.addresses.length) { map.fitBounds(bounds); } else if (cfg.addresses.length === 1) { map.setCenter(pos); }
			if (!cfg.pin) { return; }
			var icon = cfg.icons && cfg.icons.length ? (cfg.icons[i] || cfg.icons[0]) : '';
			var marker = new google.maps.Marker({
				position: pos,
				map: map,
				title: addr,
				icon: icon || undefined,
				animation: cfg.pinAnimation ? google.maps.Animation.DROP : null
			});
			var win = new google.maps.InfoWindow({ content: infobox(i, addr) });
			marker.addListener('click', function () {
				if (open) { open.close(); }
				win.open({ anchor: marker, map: map });
				open = win;
			});
			if (!cfg.popup && i === 0) {
				win.open({ anchor: marker, map: map, shouldFocus: false });
				open = win;
			}
		}

		cfg.addresses.forEach(function (addr, i) {
			var m = /^latlng=\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/i.exec(addr);
			if (m) { place(i, addr, new google.maps.LatLng(parseFloat(m[1]), parseFloat(m[2]))); return; }
			geocoder.geocode({ address: addr }, function (res, status) {
				if (status === 'OK' && res && res[0]) { place(i, addr, res[0].geometry.location); } else { done++; }
			});
		});
	}

	window.weelloowMapsInit = function () {
		document.querySelectorAll('.weelloow-gmap[data-map]').forEach(function (el) {
			if (el.getAttribute('data-done')) { return; }
			el.setAttribute('data-done', '1');
			var lazy = false;
			try { lazy = !!JSON.parse(el.getAttribute('data-map')).lazy; } catch (e) { lazy = false; }
			if (!lazy || !('IntersectionObserver' in window)) { render(el); return; }
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) { io.disconnect(); render(el); }
				});
			}, { rootMargin: '200px' });
			io.observe(el);
		});
	};
	/* Load the Maps API once a map is on the page (after consent when it was blocked). */
	var requested = false;
	function boot() {
		var maps = document.querySelectorAll('.weelloow-gmap[data-map]');
		if (!maps.length) { return; }
		if (window.google && window.google.maps && window.google.maps.Map) { window.weelloowMapsInit(); return; }
		if (requested || !maps[0].getAttribute('data-api')) { return; }
		requested = true;
		var s = document.createElement('script');
		s.src = maps[0].getAttribute('data-api');
		s.async = true;
		document.head.appendChild(s);
	}
	boot();
	document.addEventListener('weelloow:consent', function () { setTimeout(boot, 0); });
})();
