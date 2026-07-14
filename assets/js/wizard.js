/* Taxi Kam — moteur du wizard de réservation (standard et PMR).
   Config injectée par la page : window.TK = { lang, minAdvance, phone,
   phoneIntl, api, csrf, kind, i18n: {...} } */
(function () {
  'use strict';

  var TK = window.TK;
  var root = document.getElementById('wizard');
  if (!TK || !root) return;

  var I = TK.i18n;
  var state = {
    step: 1,
    total: parseInt(root.dataset.steps || '5', 10),
    date: null,
    time: null,
    when: null
  };

  /* ================= Lieux pour l'autocomplete ================= */
  var PLACES = [
    { n: 'Gare de Neuchâtel', c: 'Neuchâtel' },
    { n: 'Place Pury', c: 'Neuchâtel' },
    { n: 'Port de Neuchâtel', c: 'Neuchâtel' },
    { n: 'Hôpital Pourtalès (RHNe)', c: 'Neuchâtel' },
    { n: 'Hôpital de la Providence', c: 'Neuchâtel' },
    { n: 'Clinique Montbrillant', c: 'La Chaux-de-Fonds' },
    { n: 'Université de Neuchâtel', c: 'Neuchâtel' },
    { n: 'Stade de la Maladière', c: 'Neuchâtel' },
    { n: 'Centre Commercial Maladière', c: 'Neuchâtel' },
    { n: 'Av. des Portes-Rouges 55', c: 'Neuchâtel' },
    { n: 'Rue de l\'Hôpital', c: 'Neuchâtel' },
    { n: 'Faubourg du Lac', c: 'Neuchâtel' },
    { n: 'Av. du Premier-Mars', c: 'Neuchâtel' },
    { n: 'Rue des Moulins', c: 'Neuchâtel' },
    { n: 'Quai Ostervald', c: 'Neuchâtel' },
    { n: 'Gare de Saint-Blaise', c: 'Saint-Blaise' },
    { n: 'Gare de Corcelles-Peseux', c: 'Corcelles' },
    { n: 'Gare de Boudry', c: 'Boudry' },
    { n: 'Centre de Marin (La Tène)', c: 'Marin-Epagnier' },
    { n: 'Gare de La Chaux-de-Fonds', c: 'La Chaux-de-Fonds' },
    { n: 'Aéroport de Genève (GVA)', c: 'Genève' },
    { n: 'Aéroport de Zurich (ZRH)', c: 'Zurich' },
    { n: 'EuroAirport Bâle-Mulhouse', c: 'Bâle' },
    { n: 'Gare de Berne', c: 'Berne' },
    { n: 'Gare de Lausanne', c: 'Lausanne' },
    { n: 'Gare d\'Yverdon-les-Bains', c: 'Yverdon' },
    { n: 'Hauterive', c: 'NE' },
    { n: 'Auvernier', c: 'Milvignes' },
    { n: 'Colombier', c: 'Milvignes' },
    { n: 'Val-de-Ruz', c: 'NE' }
  ];

  function normalize(s) {
    return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
  }

  function attachAutocomplete(input) {
    var wrap = input.closest('.ac-wrap');
    if (!wrap) return;
    var list = null;
    var focusIdx = -1;

    function close() {
      if (list) { list.remove(); list = null; focusIdx = -1; }
    }
    function open(matches) {
      close();
      if (!matches.length) return;
      list = document.createElement('div');
      list.className = 'ac-list';
      list.setAttribute('role', 'listbox');
      matches.slice(0, 6).forEach(function (m) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('role', 'option');
        b.innerHTML = m.n + '<span class="ac-city">' + m.c + '</span>';
        b.addEventListener('click', function () {
          input.value = m.n + ', ' + m.c;
          close();
          input.dispatchEvent(new Event('input', { bubbles: true }));
        });
        list.appendChild(b);
      });
      wrap.appendChild(list);
    }

    input.setAttribute('autocomplete', 'off');
    input.addEventListener('input', function () {
      var q = normalize(input.value.trim());
      if (q.length < 2) { close(); return; }
      open(PLACES.filter(function (p) {
        return normalize(p.n + ' ' + p.c).indexOf(q) !== -1;
      }));
    });
    input.addEventListener('keydown', function (e) {
      if (!list) return;
      var items = list.querySelectorAll('button');
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        focusIdx = e.key === 'ArrowDown'
          ? Math.min(items.length - 1, focusIdx + 1)
          : Math.max(0, focusIdx - 1);
        items.forEach(function (it, i) { it.classList.toggle('focused', i === focusIdx); });
      } else if (e.key === 'Enter' && focusIdx >= 0) {
        e.preventDefault();
        items[focusIdx].click();
      } else if (e.key === 'Escape') {
        close();
      }
    });
    document.addEventListener('click', function (e) {
      if (!wrap.contains(e.target)) close();
    });
  }

  document.querySelectorAll('#wizard .ac-wrap input').forEach(attachAutocomplete);

  /* ================= Inverser départ / arrivée ================= */
  var swapBtn = document.getElementById('swapRoute');
  if (swapBtn) {
    swapBtn.addEventListener('click', function () {
      var from = document.getElementById('f-from');
      var to = document.getElementById('f-to');
      var tmp = from.value;
      from.value = to.value;
      to.value = tmp;
    });
  }

  /* ================= Calendrier ================= */
  var calRoot = document.getElementById('calendar');
  var calMonthLabel, calGrid, viewYear, viewMonth;
  var todayD = new Date(); todayD.setHours(0, 0, 0, 0);
  var maxD = new Date(todayD); maxD.setMonth(maxD.getMonth() + 4);

  function buildCalendar() {
    if (!calRoot) return;
    calRoot.innerHTML = '';
    var head = document.createElement('div');
    head.className = 'cal-head';
    var prev = document.createElement('button');
    prev.type = 'button'; prev.innerHTML = '&larr;'; prev.setAttribute('aria-label', I.prevMonth);
    var next = document.createElement('button');
    next.type = 'button'; next.innerHTML = '&rarr;'; next.setAttribute('aria-label', I.nextMonth);
    calMonthLabel = document.createElement('span');
    calMonthLabel.className = 'cal-month';
    calMonthLabel.setAttribute('aria-live', 'polite');
    head.appendChild(prev); head.appendChild(calMonthLabel); head.appendChild(next);
    calRoot.appendChild(head);

    calGrid = document.createElement('div');
    calGrid.className = 'cal-grid';
    calRoot.appendChild(calGrid);

    prev.addEventListener('click', function () { moveMonth(-1); });
    next.addEventListener('click', function () { moveMonth(1); });

    viewYear = todayD.getFullYear();
    viewMonth = todayD.getMonth();
    renderMonth();
  }

  function moveMonth(delta) {
    var d = new Date(viewYear, viewMonth + delta, 1);
    if (d < new Date(todayD.getFullYear(), todayD.getMonth(), 1)) return;
    if (d > maxD) return;
    viewYear = d.getFullYear();
    viewMonth = d.getMonth();
    renderMonth();
  }

  function pad(n) { return (n < 10 ? '0' : '') + n; }

  function renderMonth() {
    calMonthLabel.textContent = I.months[viewMonth] + ' ' + viewYear;
    calGrid.innerHTML = '';
    I.dows.forEach(function (d) {
      var el = document.createElement('span');
      el.className = 'cal-dow';
      el.textContent = d;
      calGrid.appendChild(el);
    });
    var first = new Date(viewYear, viewMonth, 1);
    var startOffset = (first.getDay() + 6) % 7; /* lundi en premier */
    var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
    for (var i = 0; i < startOffset; i++) {
      calGrid.appendChild(document.createElement('span'));
    }
    for (var day = 1; day <= daysInMonth; day++) {
      var cell = document.createElement('span');
      cell.className = 'cal-day';
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = day;
      var d = new Date(viewYear, viewMonth, day);
      var iso = viewYear + '-' + pad(viewMonth + 1) + '-' + pad(day);
      if (d < todayD || d > maxD) b.disabled = true;
      if (d.getTime() === todayD.getTime()) b.classList.add('today');
      if (state.date === iso) b.classList.add('selected');
      (function (isoVal) {
        b.addEventListener('click', function () {
          state.date = isoVal;
          document.getElementById('f-date').value = isoVal;
          renderMonth();
          checkAdvance();
        });
      })(iso);
      cell.appendChild(b);
      calGrid.appendChild(cell);
    }
  }

  /* ================= Choix de l'heure ================= */
  function buildTimePicker(rootId, hiddenId, stateKey) {
    var tpRoot = document.getElementById(rootId);
    if (!tpRoot) return;
    var hoursWrap = tpRoot.querySelector('.time-chips.hours');
    var minsWrap = tpRoot.querySelector('.time-chips.mins');
    var selH = null, selM = null;

    function update() {
      if (selH === null || selM === null) return;
      var val = pad(selH) + ':' + selM;
      document.getElementById(hiddenId).value = val;
      if (stateKey) { state[stateKey] = val; checkAdvance(); }
    }
    for (var h = 0; h < 24; h++) {
      (function (hh) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'time-chip';
        b.textContent = pad(hh) + ' h';
        b.addEventListener('click', function () {
          selH = hh;
          hoursWrap.querySelectorAll('.time-chip').forEach(function (c) { c.classList.remove('selected'); });
          b.classList.add('selected');
          update();
        });
        hoursWrap.appendChild(b);
      })(h);
    }
    ['00', '15', '30', '45'].forEach(function (mm) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'time-chip';
      b.textContent = ': ' + mm;
      b.addEventListener('click', function () {
        selM = mm;
        minsWrap.querySelectorAll('.time-chip').forEach(function (c) { c.classList.remove('selected'); });
        b.classList.add('selected');
        update();
      });
      minsWrap.appendChild(b);
    });
  }

  buildCalendar();
  buildTimePicker('timePicker', 'f-time', 'time');
  buildTimePicker('rdvPicker', 'f-rdv-time', null);

  /* ================= Règle des 36 h ================= */
  var advanceWarn = document.getElementById('advanceWarn');
  function pickupTs() {
    if (!state.date || !state.time) return null;
    return new Date(state.date + 'T' + state.time + ':00').getTime();
  }
  function advanceOk() {
    var ts = pickupTs();
    if (ts === null) return null;
    return ts >= Date.now() + TK.minAdvance * 3600 * 1000;
  }
  function checkAdvance() {
    if (!advanceWarn) return;
    var ok = advanceOk();
    advanceWarn.classList.toggle('visible', ok === false);
  }

  /* ================= Maintenant / plus tard ================= */
  var laterFields = document.getElementById('laterFields');
  var nowNotice = document.getElementById('nowNotice');
  var step2Next = document.querySelector('[data-step-el="2"] [data-next]');
  function applyWhen(value) {
    state.when = value;
    var later = value === 'later';
    if (laterFields) laterFields.hidden = !later;
    if (nowNotice) nowNotice.hidden = later;
    if (step2Next) step2Next.style.display = later ? '' : 'none';
  }
  document.querySelectorAll('input[name="when"]').forEach(function (radio) {
    radio.addEventListener('change', function () { applyWhen(radio.value); });
  });
  var whenChecked = root.querySelector('input[name="when"]:checked');
  if (whenChecked) applyWhen(whenChecked.value);

  /* ================= Champs conditionnels (data-show-if="name=value") ================= */
  document.querySelectorAll('[data-show-if]').forEach(function (el) {
    var rule = el.dataset.showIf.split('=');
    var name = rule[0], value = rule[1];
    function apply() {
      var checked = root.querySelector('input[name="' + name + '"]:checked');
      el.hidden = !(checked && checked.value === value);
    }
    root.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
      r.addEventListener('change', apply);
    });
    apply();
  });

  /* ================= Validation ================= */
  function setError(field, msgKey) {
    var f = document.getElementById('f-' + field);
    var wrap = f ? f.closest('.field') : document.querySelector('[data-field="' + field + '"]');
    if (!wrap) return;
    wrap.classList.add('has-error');
    var msg = wrap.querySelector('.error-msg');
    if (msg && msgKey) msg.textContent = I[msgKey] || I.required;
  }
  function clearErrors(stepEl) {
    stepEl.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
  }

  function validateStep(n) {
    var stepEl = document.querySelector('[data-step-el="' + n + '"]');
    clearErrors(stepEl);
    var ok = true;

    if (n === 1) {
      ['from', 'to'].forEach(function (id) {
        var el = document.getElementById('f-' + id);
        if (!el.value.trim()) { setError(id, 'required'); ok = false; }
      });
    }

    if (n === 2) {
      if (state.when !== 'later') { ok = false; }
      if (!state.date) { setError('date', 'dateErr'); ok = false; }
      if (!state.time) { setError('time', 'required'); ok = false; }
      if (ok && advanceOk() === false) { ok = false; checkAdvance(); }
    }

    if (n === 4) {
      if (TK.kind === 'pmr') {
        var booker = root.querySelector('input[name="booker"]:checked');
        if (booker && booker.value === 'other') {
          var pn = document.getElementById('f-passenger_name');
          if (pn && !pn.value.trim()) { setError('passenger_name', 'required'); ok = false; }
        }
      }
      var name = document.getElementById('f-name');
      if (!name.value.trim()) { setError('name', 'required'); ok = false; }
      var phone = document.getElementById('f-phone');
      if (!/^[0-9+ ().\/-]{7,20}$/.test(phone.value.trim())) { setError('phone', 'phoneErr'); ok = false; }
      var email = document.getElementById('f-email');
      if (email.value.trim() && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value.trim())) {
        setError('email', 'emailErr'); ok = false;
      }
    }

    return ok;
  }

  /* ================= Navigation ================= */
  var progressFill = document.getElementById('wpFill');
  var progressLabel = document.getElementById('wpStep');
  var progressTitle = document.getElementById('wpTitle');

  function goTo(n, skipScroll) {
    state.step = n;
    document.querySelectorAll('.wizard-step').forEach(function (s) {
      s.classList.toggle('active', s.dataset.stepEl === String(n));
    });
    if (progressFill) progressFill.style.width = (n / state.total * 100) + '%';
    if (progressLabel) progressLabel.textContent = I.step.replace('{n}', n).replace('{total}', state.total);
    if (progressTitle) {
      var stepEl = document.querySelector('[data-step-el="' + n + '"]');
      var h = stepEl.querySelector('h2');
      progressTitle.textContent = h ? h.textContent : '';
    }
    if (n === state.total) buildSummary();
    if (!skipScroll) {
      var top = root.getBoundingClientRect().top + window.pageYOffset - 90;
      window.scrollTo({ top: top, behavior: 'smooth' });
    }
  }

  root.addEventListener('click', function (e) {
    var next = e.target.closest('[data-next]');
    if (next) {
      if (validateStep(state.step)) goTo(Math.min(state.total, state.step + 1));
      return;
    }
    var back = e.target.closest('[data-back]');
    if (back) { goTo(Math.max(1, state.step - 1)); return; }
    var jump = e.target.closest('[data-goto]');
    if (jump) { goTo(parseInt(jump.dataset.goto, 10)); }
  });

  /* ================= Résumé ================= */
  function radioLabel(name) {
    var checked = root.querySelector('input[name="' + name + '"]:checked');
    if (!checked) return '';
    var lbl = root.querySelector('label[for="' + checked.id + '"] strong');
    return lbl ? lbl.textContent : checked.value;
  }

  function buildSummary() {
    function set(id, val) {
      var el = document.getElementById(id);
      if (el) el.innerHTML = val;
    }
    var from = document.getElementById('f-from').value;
    var to = document.getElementById('f-to').value;
    set('sum-trip', esc(from) + ' &rarr; ' + esc(to));

    var dateTxt = '';
    if (state.date) {
      var d = new Date(state.date + 'T00:00:00');
      dateTxt = d.getDate() + ' ' + I.months[d.getMonth()].toLowerCase() + ' ' + d.getFullYear();
    }
    set('sum-when', esc(dateTxt) + ' · <span class="mono">' + esc(state.time || '') + '</span>');

    var parts = [radioLabel('trip_type')];
    if (TK.kind === 'reservation') parts.push(radioLabel('vehicle'));
    if (TK.kind === 'pmr') {
      parts.push(radioLabel('mobility'));
      parts.push(radioLabel('escort'));
    }
    var pax = document.getElementById('f-passengers');
    if (pax) parts.push(pax.value + ' pax');
    set('sum-course', esc(parts.filter(Boolean).join(' · ')));

    var contact = [
      document.getElementById('f-name').value,
      document.getElementById('f-phone').value,
      document.getElementById('f-email').value
    ].filter(Boolean).map(esc).join('<br>');
    set('sum-contact', contact);
  }

  function esc(s) {
    var div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  /* ================= Envoi ================= */
  var submitBtn = document.getElementById('wizardSubmit');
  if (submitBtn) {
    submitBtn.addEventListener('click', function () {
      submitBtn.disabled = true;
      submitBtn.textContent = I.loading;

      var payload = {
        action: TK.kind,
        csrf: TK.csrf,
        lang: TK.lang,
        website: document.getElementById('f-website') ? document.getElementById('f-website').value : '',
        from: document.getElementById('f-from').value,
        to: document.getElementById('f-to').value,
        date: state.date,
        time: state.time,
        trip_type: (root.querySelector('input[name="trip_type"]:checked') || {}).value,
        passengers: document.getElementById('f-passengers').value,
        name: document.getElementById('f-name').value,
        phone: document.getElementById('f-phone').value,
        email: document.getElementById('f-email').value,
        notes: document.getElementById('f-notes') ? document.getElementById('f-notes').value : ''
      };
      if (TK.kind === 'reservation') {
        payload.vehicle = (root.querySelector('input[name="vehicle"]:checked') || {}).value;
        payload.for_whom = (root.querySelector('input[name="for_whom"]:checked') || {}).value;
      } else {
        payload.mobility = (root.querySelector('input[name="mobility"]:checked') || {}).value;
        payload.escort = (root.querySelector('input[name="escort"]:checked') || {}).value;
        payload.rdv_time = document.getElementById('f-rdv-time').value;
        payload.arrival_info = (document.getElementById('f-arrival_info') || {}).value || '';
        payload.booker = (root.querySelector('input[name="booker"]:checked') || {}).value;
        payload.passenger_name = (document.getElementById('f-passenger_name') || {}).value || '';
        payload.passenger_phone = (document.getElementById('f-passenger_phone') || {}).value || '';
      }

      fetch(TK.api, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.ok) {
          var success = document.getElementById('wizardSuccess');
          document.getElementById('successRef').textContent = res.ref;
          root.hidden = true;
          success.hidden = false;
          success.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
          submitBtn.disabled = false;
          submitBtn.textContent = I.submit;
          if (res.error === 'advance') {
            goTo(2);
            checkAdvance();
            advanceWarn.classList.add('visible');
          } else if (res.field) {
            setError(res.field, res.error === 'phone' ? 'phoneErr' : (res.error === 'email' ? 'emailErr' : 'required'));
          } else {
            alert(I.serverErr);
          }
        }
      })
      .catch(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = I.submit;
        alert(I.serverErr);
      });
    });
  }

  goTo(1, true);
})();
