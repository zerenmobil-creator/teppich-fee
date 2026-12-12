/**
 * Teppichfee Bestellformular – Frontend-Logik
 *
 * Baut alle dynamischen Inhalte über sichere DOM-Methoden (createElement /
 * textContent) auf – kein innerHTML mit dynamischen Werten (XSS-Schutz).
 */
(function () {
	'use strict';

	if (typeof window.TF_DATA === 'undefined') {
		return;
	}

	var D = window.TF_DATA;
	var form = document.getElementById('tf-form');
	if (!form) {
		return;
	}

	var carpetsWrap = form.querySelector('#tf-carpets');
	var tpl = document.getElementById('tf-carpet-template');
	var currentStep = 1;
	var uid = 0;

	/* ---------- kleine DOM-Helfer ---------- */

	function el(tag, className, text) {
		var node = document.createElement(tag);
		if (className) { node.className = className; }
		if (text != null) { node.textContent = text; }
		return node;
	}

	function euro(n) {
		n = Math.round((Number(n) || 0) * 100) / 100;
		return n.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + (D.currency || '€');
	}

	function round2(n) {
		return Math.round((Number(n) || 0) * 100) / 100;
	}

	function t(key) {
		return (D.i18n && D.i18n[key]) ? D.i18n[key] : key;
	}

	function showError(msg) {
		var box = form.querySelector('.tf-global-error');
		box.textContent = msg;
		box.hidden = false;
		box.scrollIntoView({ behavior: 'smooth', block: 'center' });
	}

	function clearError() {
		var box = form.querySelector('.tf-global-error');
		box.hidden = true;
		box.textContent = '';
	}

	function stripTags(html) {
		var tmp = document.createElement('div');
		tmp.textContent = ''; // sicherstellen leer
		// html könnte Markup enthalten – wir extrahieren nur den Text.
		var parser = new DOMParser();
		var doc = parser.parseFromString(String(html), 'text/html');
		return (doc.body.textContent || '').trim();
	}

	/* ---------- PLZ-Regeln (Spiegel der Serverlogik) ---------- */

	var plzRules = (function parse(raw) {
		var rules = [];
		if (!raw) {
			return rules;
		}
		String(raw).split(/[\s,;]+/).forEach(function (tok) {
			tok = tok.trim();
			if (!tok) { return; }
			if (tok.indexOf('-') !== -1) {
				var p = tok.split('-');
				var from = parseInt(String(p[0]).replace(/\D/g, ''), 10);
				var to = parseInt(String(p[1]).replace(/\D/g, ''), 10);
				if (isNaN(from) || isNaN(to)) { return; }
				if (from > to) { var tmp = from; from = to; to = tmp; }
				rules.push({ from: from, to: to });
			} else {
				var n = parseInt(tok.replace(/\D/g, ''), 10);
				if (isNaN(n)) { return; }
				rules.push({ from: n, to: n });
			}
		});
		return rules;
	})(D.allowedPlz);

	function isPlzAllowed(plz) {
		if (!plzRules.length) { return true; }
		var num = parseInt(String(plz).replace(/\D/g, ''), 10);
		if (isNaN(num)) { return false; }
		for (var i = 0; i < plzRules.length; i++) {
			if (num >= plzRules[i].from && num <= plzRules[i].to) { return true; }
		}
		return false;
	}

	// Mindestbestellwert je Abhol-PLZ (Spiegel von tf_min_order_for_plz).
	function getMinOrder() {
		var min = Number(D.minOrder) || 0;
		var plz = parseInt(String(readAddress('pickup').plz || '').replace(/\D/g, ''), 10);
		if (isNaN(plz) || !D.minOrderZones) { return min; }
		D.minOrderZones.forEach(function (z) {
			String(z.plz).split(/[\s,;]+/).forEach(function (tok) {
				if (!tok) { return; }
				var p = tok.split('-');
				var from = parseInt(p[0], 10);
				var to = parseInt(p[1] || p[0], 10);
				if (plz >= from && plz <= to) { min = Math.max(min, Number(z.min) || 0); }
			});
		});
		return min;
	}

	/* ---------- Teppiche ---------- */

	function addCarpet() {
		uid++;
		var frag = tpl.content.cloneNode(true);
		var node = frag.querySelector('[data-carpet]');

		node.querySelectorAll('input[type="radio"]').forEach(function (r) {
			r.name = 'tf-type-' + uid;
		});

		wireCarpet(node);
		carpetsWrap.appendChild(node);
		renumber();
		recalc();
	}

	function renumber() {
		var carpets = carpetsWrap.querySelectorAll('[data-carpet]');
		carpets.forEach(function (node, i) {
			var num = node.querySelector('.tf-carpet-num');
			if (num) { num.textContent = i + 1; }
			var rm = node.querySelector('[data-remove]');
			if (rm) { rm.style.display = carpets.length > 1 ? '' : 'none'; }
		});
	}

	function wireCarpet(node) {
		var unsureInfo = node.querySelector('[data-info-unsure]');
		var unsureBtn = node.querySelector('[data-unsure]');

		node.querySelectorAll('[data-type]').forEach(function (radio) {
			radio.addEventListener('change', function () {
				// Bewusste Auswahl des Kunden merken (für spätere Wiederherstellung).
				node.dataset.userType = radio.value;
				if (unsureInfo) { unsureInfo.hidden = true; }
				if (unsureBtn) { unsureBtn.setAttribute('aria-expanded', 'false'); }
				node.querySelectorAll('.tf-type-card').forEach(function (c) { c.classList.remove('tf-invalid'); });
				recalcCarpet(node);
				recalc();
			});
		});

		if (unsureBtn && unsureInfo) {
			unsureBtn.addEventListener('click', function () {
				var open = unsureInfo.hidden;
				unsureInfo.hidden = !open;
				unsureBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		node.querySelectorAll('[data-pkg]').forEach(function (cb) {
			cb.addEventListener('change', function () {
				recalcCarpet(node);
				recalc();
			});
		});
		node.querySelectorAll('[data-pkg-info]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var box = node.querySelector('[data-pkg-info-box="' + btn.getAttribute('data-pkg-info') + '"]');
				if (!box) { return; }
				box.hidden = !box.hidden;
				btn.setAttribute('aria-expanded', box.hidden ? 'false' : 'true');
			});
		});

		[node.querySelector('[data-width]'), node.querySelector('[data-length]')].forEach(function (inp) {
			inp.addEventListener('input', function () {
				inp.classList.remove('tf-invalid');
				recalcCarpet(node);
				recalc();
			});
		});

		var rm = node.querySelector('[data-remove]');
		if (rm) {
			rm.addEventListener('click', function () {
				node.remove();
				renumber();
				recalc();
			});
		}

		wireDropzone(node);
	}

	function getCarpetData(node) {
		var typeInput = node.querySelector('[data-type]:checked');
		var type = typeInput ? typeInput.value : '';
		var width = parseFloat(node.querySelector('[data-width]').value) || 0;
		var length = parseFloat(node.querySelector('[data-length]').value) || 0;
		var rate = Number(type === 'hand' ? D.rateHand : (type === 'auto' ? D.rateAuto : 0)) || 0;
		var pkgs = [];
		node.querySelectorAll('[data-pkg]:checked').forEach(function (cb) {
			pkgs.push(cb.value);
			if (rate) { rate += Number((D.pkgRates || {})[cb.value]) || 0; }
		});
		var area = round2((width / 100) * (length / 100));
		var price = round2(area * rate);
		var photos = [];
		node.querySelectorAll('[data-photos] .tf-photo[data-id]').forEach(function (p) {
			photos.push(parseInt(p.getAttribute('data-id'), 10));
		});
		return {
			node: node, type: type, width: width, length: length,
			area: area, rate: rate, price: price, photos: photos, pkgs: pkgs,
			valid: !!type && width > 0 && length > 0
		};
	}

	// Zeigt den Infotext passend zur aktuell gewählten Reinigungsart.
	function applyTypeDisplay(node) {
		var checked = node.querySelector('[data-type]:checked');
		var val = checked ? checked.value : '';
		node.querySelector('[data-info-auto]').hidden = val !== 'auto';
		node.querySelector('[data-info-hand]').hidden = val !== 'hand';
	}

	// Erzwingt Handwäsche bei Teppichen unter der Maschinen-Mindestfläche.
	function enforceMinArea(node) {
		var threshold = Number(D.minMachineArea) || 0;
		var w = parseFloat(node.querySelector('[data-width]').value) || 0;
		var l = parseFloat(node.querySelector('[data-length]').value) || 0;
		var area = round2((w / 100) * (l / 100));

		var autoInput = node.querySelector('[data-type][value="auto"]');
		var handInput = node.querySelector('[data-type][value="hand"]');
		var autoCard = autoInput ? autoInput.closest('.tf-type-card') : null;
		var notice = node.querySelector('[data-minarea-notice]');
		var unsureInfo = node.querySelector('[data-info-unsure]');

		var forced = threshold > 0 && area > 0 && area < threshold;

		if (forced) {
			if (autoInput) { autoInput.disabled = true; autoInput.checked = false; }
			if (autoCard) { autoCard.classList.add('tf-type-disabled'); }
			if (handInput && !handInput.checked) { handInput.checked = true; }
			if (unsureInfo) { unsureInfo.hidden = true; }
			if (notice) { notice.hidden = false; }
		} else {
			if (autoInput) { autoInput.disabled = false; }
			if (autoCard) { autoCard.classList.remove('tf-type-disabled'); }
			if (notice) { notice.hidden = true; }

			// Bewusste Auswahl des Kunden wiederherstellen.
			var ut = node.dataset.userType || '';
			if (ut === 'auto' && autoInput) { autoInput.checked = true; if (handInput) { handInput.checked = false; } }
			else if (ut === 'hand' && handInput) { handInput.checked = true; if (autoInput) { autoInput.checked = false; } }
			else { if (autoInput) { autoInput.checked = false; } if (handInput) { handInput.checked = false; } }
		}

		applyTypeDisplay(node);
	}

	function recalcCarpet(node) {
		enforceMinArea(node);

		var d = getCarpetData(node);
		var areaLine = node.querySelector('[data-area-line]');
		var areaVal = node.querySelector('[data-area]');
		var priceEl = node.querySelector('[data-carpet-price]');

		if (d.width > 0 && d.length > 0) {
			areaLine.hidden = false;
			areaVal.textContent = String(d.area).replace('.', ',');
		} else {
			areaLine.hidden = true;
		}
		priceEl.textContent = (d.valid && d.price > 0) ? euro(d.price) : '–';
	}

	/* ---------- Foto-Upload ---------- */

	function wireDropzone(node) {
		var dz = node.querySelector('[data-dropzone]');
		var input = node.querySelector('[data-file]');
		var photosWrap = node.querySelector('[data-photos]');

		dz.addEventListener('click', function () { input.click(); });
		dz.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
		});
		dz.addEventListener('dragover', function (e) { e.preventDefault(); dz.classList.add('is-drag'); });
		dz.addEventListener('dragleave', function () { dz.classList.remove('is-drag'); });
		dz.addEventListener('drop', function (e) {
			e.preventDefault();
			dz.classList.remove('is-drag');
			handleFiles(e.dataTransfer.files, photosWrap);
		});
		input.addEventListener('change', function () {
			handleFiles(input.files, photosWrap);
			input.value = '';
		});
	}

	function countPhotos(wrap) {
		return wrap.querySelectorAll('.tf-photo').length;
	}

	function handleFiles(files, wrap) {
		var list = Array.prototype.slice.call(files);
		for (var i = 0; i < list.length; i++) {
			var file = list[i];
			if (D.maxPhotos > 0 && countPhotos(wrap) >= D.maxPhotos) {
				showError(t('tooManyPhotos'));
				break;
			}
			if (file.type.indexOf('image/') !== 0) {
				showError(t('notImage'));
				continue;
			}
			if (file.size > D.maxPhotoMB * 1024 * 1024) {
				showError(t('fileTooBig'));
				continue;
			}
			uploadFile(file, wrap);
		}
	}

	function uploadFile(file, wrap) {
		clearError();
		var box = el('div', 'tf-photo is-uploading');
		box.appendChild(el('span', 'tf-spinner'));
		wrap.appendChild(box);

		var fd = new FormData();
		fd.append('action', 'tf_upload_photo');
		fd.append('nonce', D.nonce);
		fd.append('file', file);

		fetch(D.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success && res.data && res.data.id) {
					box.classList.remove('is-uploading');
					box.textContent = '';
					box.setAttribute('data-id', String(parseInt(res.data.id, 10)));

					var img = el('img');
					img.src = res.data.thumb || res.data.url || '';
					img.alt = '';
					box.appendChild(img);

					var rm = el('button', 'tf-photo-remove', '✕');
					rm.type = 'button';
					rm.setAttribute('aria-label', 'Foto entfernen');
					rm.addEventListener('click', function () { box.remove(); });
					box.appendChild(rm);
				} else {
					box.remove();
					showError((res && res.data && res.data.message) ? res.data.message : t('uploadError'));
				}
			})
			.catch(function () {
				box.remove();
				showError(t('uploadError'));
			});
	}

	/* ---------- Preisberechnung gesamt ---------- */

	function getSubtotal() {
		var sub = 0;
		carpetsWrap.querySelectorAll('[data-carpet]').forEach(function (node) {
			var d = getCarpetData(node);
			if (d.valid) { sub += d.price; }
		});
		return round2(sub);
	}

	function recalc() {
		var sub = getSubtotal();
		form.querySelector('.tf-subtotal').textContent = sub > 0 ? euro(sub) : '–';
	}

	/* ---------- Adressen ---------- */

	function readAddress(scope) {
		var box = form.querySelector('[data-address="' + scope + '"]');
		var obj = {};
		box.querySelectorAll('[data-field]').forEach(function (inp) {
			obj[inp.getAttribute('data-field')] = inp.value.trim();
		});
		return obj;
	}

	function markInvalid(scope, fields) {
		var box = form.querySelector('[data-address="' + scope + '"]');
		box.querySelectorAll('[data-field]').forEach(function (inp) {
			inp.classList.toggle('tf-invalid', fields.indexOf(inp.getAttribute('data-field')) !== -1);
		});
	}

	function validatePickup() {
		var a = readAddress('pickup');
		var missing = [];
		['first_name', 'last_name', 'street', 'plz', 'city', 'phone', 'email'].forEach(function (f) {
			if (!a[f]) { missing.push(f); }
		});
		if (a.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(a.email)) { missing.push('email'); }
		markInvalid('pickup', missing);
		if (missing.length) {
			showError(t('required'));
			return false;
		}
		if (!isPlzAllowed(a.plz)) {
			markInvalid('pickup', ['plz']);
			showError(stripTags(D.plzNotice));
			return false;
		}
		return true;
	}

	function validateDelivery() {
		if (!form.querySelector('#tf-delivery-diff').checked) { return true; }
		var a = readAddress('delivery');
		var missing = [];
		['first_name', 'last_name', 'street', 'plz', 'city'].forEach(function (f) {
			if (!a[f]) { missing.push(f); }
		});
		markInvalid('delivery', missing);
		if (missing.length) {
			showError(t('required'));
			return false;
		}
		return true;
	}

	/* ---------- PLZ Live-Feedback ---------- */

	function wirePlzFeedback() {
		var box = form.querySelector('[data-address="pickup"]');
		var plzInput = box.querySelector('[data-field="plz"]');
		var fb = form.querySelector('[data-plz-feedback]');

		function update() {
			var val = plzInput.value.trim();
			if (val.length < 4) { fb.hidden = true; return; }
			fb.hidden = false;
			fb.className = 'tf-plz-feedback';
			if (isPlzAllowed(val)) {
				fb.classList.add('is-ok');
				fb.textContent = t('plzOk');
				plzInput.classList.remove('tf-invalid');
			} else {
				fb.classList.add('is-error');
				fb.textContent = stripTags(D.plzNotice);
			}
		}
		plzInput.addEventListener('input', update);
		plzInput.addEventListener('blur', update);
	}

	/* ---------- Validierung Schritt 1 ---------- */

	function fmtRange(key, min, max) {
		return t(key).replace('%min%', min).replace('%max%', max);
	}

	function validateCarpets() {
		var carpets = carpetsWrap.querySelectorAll('[data-carpet]');
		if (!carpets.length) {
			showError(t('required'));
			return false;
		}
		var ok = true;
		var msg = t('invalidSize');
		carpets.forEach(function (node) {
			var d = getCarpetData(node);
			var w = node.querySelector('[data-width]');
			var l = node.querySelector('[data-length]');
			if (!d.type) {
				node.querySelectorAll('.tf-type-card').forEach(function (c) { c.classList.add('tf-invalid'); });
				ok = false;
			}
			if (!(d.width > 0)) {
				w.classList.add('tf-invalid'); ok = false;
			} else if (d.width < D.widthMin || d.width > D.widthMax) {
				w.classList.add('tf-invalid'); ok = false;
				msg = fmtRange('widthRange', D.widthMin, D.widthMax);
			}
			if (!(d.length > 0)) {
				l.classList.add('tf-invalid'); ok = false;
			} else if (d.length < D.lengthMin || d.length > D.lengthMax) {
				l.classList.add('tf-invalid'); ok = false;
				msg = fmtRange('lengthRange', D.lengthMin, D.lengthMax);
			}
		});
		if (!ok) {
			showError(msg);
		}
		return ok;
	}

	/* ---------- Übersicht (Schritt 3) ---------- */

	function buildSummary() {
		var wrap = form.querySelector('#tf-summary');
		wrap.textContent = '';

		carpetsWrap.querySelectorAll('[data-carpet]').forEach(function (node, i) {
			var d = getCarpetData(node);
			if (!d.valid) { return; }
			var tfFee = node.dataset.tfFee === '1';
			var typeLabel = tfFee ? 'Teppich-Fee entscheidet' : (d.type === 'hand' ? 'Handwäsche' : 'Vollautomatische Reinigung');
			var meta = typeLabel + ' · ' + d.width + ' × ' + d.length + ' cm · ' +
				String(d.area).replace('.', ',') + ' m²';
			if (d.pkgs.length) {
				meta += ' · ' + d.pkgs.map(function (p) { return (D.pkgLabels || {})[p] || p; }).join(', ');
			}
			if (d.photos.length) {
				meta += ' · ' + d.photos.length + (d.photos.length === 1 ? ' Foto' : ' Fotos');
			}

			var row = el('div', 'tf-summary-row');
			var left = el('div');
			left.appendChild(el('span', 'tf-summary-desc', t('carpet') + ' ' + (i + 1)));
			left.appendChild(el('span', 'tf-summary-meta', meta));
			row.appendChild(left);
			row.appendChild(el('div', 'tf-summary-price', (tfFee ? 'ab ' : '') + euro(d.price)));
			wrap.appendChild(row);
		});
		if (carpetsWrap.querySelector('[data-carpet][data-tf-fee="1"]')) {
			wrap.appendChild(el('div', 'tf-summary-fee-note', 'Preis wird nach Prüfung berechnet: Bei „Teppich-Fee entscheidet“ gilt vorläufig die Maschinenreinigung (8 € pro m²). Ist Handwäsche nötig, rufen wir Sie vorher an.'));
		}

		// Adressen (alle Werte über textContent → sicher).
		var pickup = readAddress('pickup');
		var addr = el('div', 'tf-summary-addr');
		appendAddress(addr, 'Abholung', pickup);
		if (form.querySelector('#tf-delivery-diff').checked) {
			addr.appendChild(el('br'));
			addr.appendChild(el('br'));
			appendAddress(addr, 'Lieferung', readAddress('delivery'));
		}
		wrap.appendChild(addr);

		updateTotal();
	}

	function appendAddress(container, title, a) {
		container.appendChild(el('strong', null, title));
		container.appendChild(document.createTextNode((a.first_name + ' ' + a.last_name).trim()));
		container.appendChild(el('br'));
		container.appendChild(document.createTextNode(a.street || ''));
		container.appendChild(el('br'));
		container.appendChild(document.createTextNode((a.plz + ' ' + a.city).trim()));
	}

	function updateTotal() {
		var sub = getSubtotal();
		var min = getMinOrder();
		var minBox = form.querySelector('#tf-min-order');
		var accept = form.querySelector('#tf-accept-min');
		var totalEl = form.querySelector('.tf-total');
		var submitBtn = form.querySelector('#tf-submit');
		var total = sub;

		if (min > 0 && sub < min) {
			total = min;
			var diff = round2(min - sub);
			minBox.hidden = false;
			minBox.querySelector('.tf-min-order-text').textContent =
				t('minOrderNotice').replace('%min%', euro(min)).replace('%diff%', euro(diff));
			minBox.querySelector('.tf-min-order-accept').textContent =
				t('minOrderAccept').replace('%min%', euro(min));
			submitBtn.disabled = !accept.checked;
		} else {
			minBox.hidden = true;
			accept.checked = false;
			submitBtn.disabled = false;
		}

		totalEl.textContent = euro(total);
		return total;
	}

	/* ---------- Absenden ---------- */

	function submitOrder() {
		clearError();
		var sub = getSubtotal();
		var min = getMinOrder();
		var acceptMin = false;

		if (min > 0 && sub < min) {
			acceptMin = form.querySelector('#tf-accept-min').checked;
			if (!acceptMin) {
				showError(t('minOrderNotice').replace('%min%', euro(min)).replace('%diff%', euro(round2(min - sub))));
				return;
			}
		}

		var carpets = [];
		carpetsWrap.querySelectorAll('[data-carpet]').forEach(function (node) {
			var d = getCarpetData(node);
			if (d.valid) {
				carpets.push({ type: d.type, width: d.width, length: d.length, photos: d.photos, pkgs: d.pkgs, fee: node.dataset.tfFee === '1' });
			}
		});

		if (!carpets.length) {
			showError(t('invalidSize'));
			return;
		}

		var payload = {
			carpets: carpets,
			pickup: readAddress('pickup'),
			delivery_diff: form.querySelector('#tf-delivery-diff').checked,
			delivery: readAddress('delivery'),
			accept_min: acceptMin
		};

		var btn = form.querySelector('#tf-submit');
		btn.classList.add('is-loading');
		btn.disabled = true;

		var fd = new FormData();
		fd.append('action', 'tf_create_order');
		fd.append('nonce', D.nonce);
		fd.append('payload', JSON.stringify(payload));

		fetch(D.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success && res.data && res.data.redirect) {
					window.location.href = res.data.redirect;
				} else {
					btn.classList.remove('is-loading');
					btn.disabled = false;
					showError((res && res.data && res.data.message) ? res.data.message : t('genericError'));
				}
			})
			.catch(function () {
				btn.classList.remove('is-loading');
				btn.disabled = false;
				showError(t('genericError'));
			});
	}

	/* ---------- Schritt-Navigation ---------- */

	function goToStep(step) {
		clearError();
		if (step === 3) { buildSummary(); }

		currentStep = step;
		form.querySelectorAll('.tf-panel').forEach(function (p) {
			p.classList.toggle('is-active', parseInt(p.getAttribute('data-panel'), 10) === step);
		});
		form.querySelectorAll('.tf-step-indicator').forEach(function (ind) {
			var s = parseInt(ind.getAttribute('data-step'), 10);
			ind.classList.toggle('is-active', s === step);
			ind.classList.toggle('is-done', s < step);
		});
		form.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function nextStep() {
		if (currentStep === 1 && !validateCarpets()) { return; }
		if (currentStep === 2 && !(validatePickup() && validateDelivery())) { return; }
		goToStep(Math.min(3, currentStep + 1));
	}

	function prevStep() {
		goToStep(Math.max(1, currentStep - 1));
	}

	/* ---------- Init ---------- */

	form.querySelectorAll('[data-next]').forEach(function (b) { b.addEventListener('click', nextStep); });
	form.querySelectorAll('[data-prev]').forEach(function (b) { b.addEventListener('click', prevStep); });

	form.querySelector('#tf-add-carpet').addEventListener('click', addCarpet);

	form.querySelector('#tf-delivery-diff').addEventListener('change', function () {
		form.querySelector('.tf-delivery-fields').hidden = !this.checked;
	});

	form.querySelector('#tf-accept-min').addEventListener('change', updateTotal);
	form.querySelector('#tf-submit').addEventListener('click', submitOrder);

	wirePlzFeedback();
	addCarpet();
})();

/* Kompakter Schritt 1 (11.12.2026): Zusatzpakete und Fotos erst nach „Weiter zur Buchung“ */
(function () {
	function tfCompactInit() {
		var tfCompactLive = true; // live seit 11.12.2026 (Freigabe Cem)
		if (!tfCompactLive) { return; }
		var st = document.createElement('style');
		st.textContent = '.tf-minarea-notice[hidden]{display:none!important}' +
			'.tf-form.tf-compact .tf-field-group.tf-extra{display:none!important}' +
			'.tf-form.tf-compact .tf-type-info:not(.tf-info-unsure){display:none!important}' +
			'@media (max-width:600px){.tf-form.tf-compact .tf-type-cards{grid-template-columns:1fr 1fr;gap:8px}' +
			'.tf-form.tf-compact .tf-type-unsure{padding-top:8px;padding-bottom:8px}}' +
			'.tf-pricebar{position:fixed;z-index:9989;display:none;align-items:center;justify-content:space-between;box-sizing:border-box;padding:10px 16px;' +
			'background:#10214E;color:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(16,33,78,.25);font-size:15px}' +
			'.tf-pricebar.is-on{display:flex}.tf-pricebar strong{font-size:20px;color:#F3B740}' +
			// Schlanke Variante oben auf der Startseite (Widget-Klasse tf-slim)
			'.tf-slim .tf-intro,.tf-slim .tf-wa-banner,.tf-slim .tf-steps,.tf-slim .tf-size-hint,.tf-slim [data-area-line],.tf-slim .tf-carpet:first-child .tf-carpet-head,.tf-slim .tf-carpet:first-child .tf-carpet-head + .tf-field-group > .tf-label:first-child{display:none!important}' +
			'.tf-slim .tf-panel[data-panel="1"]{border:2px solid #F3B740;border-radius:16px;padding:16px 14px;background:#FFF3D6;box-shadow:0 6px 20px rgba(16,33,78,.10)}' +
			'.tf-slim .tf-panel[data-panel="1"]::before{content:"Kostenrechner";display:block;font-family:lemonde-journal,serif;font-weight:700;font-size:22px;line-height:1.2;color:#10214E;margin:0 0 10px}' +
			'.tf-slim .tf-btn-add{padding-top:8px!important;padding-bottom:8px!important;font-size:14px!important}' +
			'.tf-slim .tf-compact .tf-subtotal-bar{display:none!important}' +
			'.tf-slim .tf-compact .tf-carpets:has(.tf-carpet + .tf-carpet) ~ .tf-subtotal-bar{display:flex!important}' +
			'.tf-slim .tf-compact .tf-type-unsure{background:none!important;border:0!important;box-shadow:none!important;padding:2px 0!important;text-decoration:underline;font-size:13px;color:#10214E!important;width:auto!important}' +
			'.tf-slim{margin:8px 0 16px;text-align:left}';
		document.head.appendChild(st);
		document.querySelectorAll('.tf-form').forEach(function (form) {
			var p1 = form.querySelector('.tf-panel[data-panel="1"]');
			var wrap = form.querySelector('.tf-carpets');
			if (!p1 || !wrap) { return; }
			var btn = p1.querySelector('[data-next]');
			if (!btn) { return; }
			var origLabel = btn.textContent;
			function mark() {
				form.querySelectorAll('[data-carpet] .tf-field-group').forEach(function (g) {
					if (g.querySelector('.tf-pkgs, [data-dropzone]')) { g.classList.add('tf-extra'); }
				});
			}
			// Kompakt nur im schlanken Rechner der Startseite (Cem 11.12.); Buchungsseite bleibt volle Ansicht
			if (form.closest('.tf-slim')) {
				mark();
				new MutationObserver(mark).observe(wrap, { childList: true });
				form.classList.add('tf-compact');
				btn.textContent = 'Weiter zur Buchung';
			} else {
				// 11.12.2026: Teppiche aus dem Startseiten-Rechner auf der Buchungsseite vorausfuellen
				try {
					var tfPf = JSON.parse(sessionStorage.getItem('tfPrefill') || 'null');
					if (tfPf && tfPf.length) {
						sessionStorage.removeItem('tfPrefill');
						var tfAdd = form.querySelector('.tf-btn-add');
						for (var k = 1; k < tfPf.length; k++) { if (tfAdd) { tfAdd.click(); } }
						var tfCs = form.querySelectorAll('[data-carpet]');
						var tfSet = function (el, val) { if (!el) { return; } el.value = val; el.dispatchEvent(new Event('input', { bubbles: true })); el.dispatchEvent(new Event('change', { bubbles: true })); };
						tfPf.forEach(function (d, k) {
							var c = tfCs[k]; if (!c) { return; }
							tfSet(c.querySelector('[data-width]'), d.w);
							tfSet(c.querySelector('[data-length]'), d.l);
							var r = d.t ? c.querySelector('[data-type][value="' + d.t + '"]') : null;
							if (r) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
						});
					}
				} catch (err) {}
			}
			p1.addEventListener('click', function (e) {
				if (!form.classList.contains('tf-compact') || !e.target.closest || e.target.closest('[data-next]') !== btn) { return; }
				var ok = true;
				form.querySelectorAll('[data-carpet]').forEach(function (c) {
					var w = c.querySelector('[data-width]'), l = c.querySelector('[data-length]');
					if (!c.querySelector('[data-type]:checked') || !w || !w.value || !l || !l.value) { ok = false; }
				});
				if (!ok) { return; } // normale Prüfung zeigt die Fehler
				e.stopImmediatePropagation();
				e.preventDefault();
				// 11.12.2026 (Cem): Startseiten-Rechner leitet auf die Buchungsseite weiter, Teppiche werden mitgenommen
				try {
					var tfData = [];
					form.querySelectorAll('[data-carpet]').forEach(function (c) {
						var t = c.querySelector('[data-type]:checked');
						tfData.push({ w: c.querySelector('[data-width]').value, l: c.querySelector('[data-length]').value, t: t ? t.value : '' });
					});
					sessionStorage.setItem('tfPrefill', JSON.stringify(tfData));
					window.location.href = '/teppichreinigung-buchen/';
					return;
				} catch (err) { /* Fallback: wie bisher auf der Seite aufklappen */ }
				form.classList.remove('tf-compact');
				btn.textContent = origLabel;
				var g = form.querySelector('.tf-extra');
				if (g) { g.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
			}, true);

			// Feste Preisleiste über der Handy-Leiste (Anrufen/WhatsApp/Buchen): immer der Gesamtpreis
			var tot = form.querySelector('.tf-subtotal');
			if (!tot) { return; }
			var pb = document.createElement('div');
			pb.className = 'tf-pricebar';
			pb.setAttribute('aria-live', 'polite');
			pb.innerHTML = '<span>Gesamtpreis</span><strong>–</strong>';
			document.body.appendChild(pb);
			function updBar() {
				var mb = document.querySelector('.tf-bar');
				var txt = (tot.textContent || '').trim();
				var fr = form.getBoundingClientRect();
				var show = mb && mb.offsetHeight > 0 && p1.classList.contains('is-active') &&
					txt && txt !== '–' && fr.top < window.innerHeight && fr.bottom > 0;
				if (show) {
					var r = mb.getBoundingClientRect();
					pb.style.bottom = (window.innerHeight - r.top + 6) + 'px';
					pb.style.left = r.left + 'px';
					pb.style.width = r.width + 'px';
					pb.querySelector('strong').textContent = txt;
				}
				pb.classList.toggle('is-on', !!show);
			}
			new MutationObserver(updBar).observe(tot, { childList: true, characterData: true, subtree: true });
			new MutationObserver(updBar).observe(p1, { attributes: true, attributeFilter: ['class'] });
			window.addEventListener('scroll', updBar, { passive: true });
			window.addEventListener('resize', updBar);
			updBar();
		});
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', tfCompactInit); } else { tfCompactInit(); }
})();
