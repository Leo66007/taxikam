/* Taxi Kam — formulaires simples (devis, contact, candidature) */
(function () {
  'use strict';

  var form = document.querySelector('[data-tk-form]');
  if (!form) return;

  var kind = form.dataset.tkForm;
  var cfg = window.TKF || {};
  var files = [];
  /* getAttribute : le champ caché name="action" masque form.action (DOM clobbering) */
  var actionUrl = form.getAttribute('action');

  /* ---------- Zone d'upload (candidature) ---------- */
  var zone = form.querySelector('.upload-zone');
  if (zone) {
    var fileInput = zone.querySelector('input[type="file"]');
    var list = form.querySelector('.upload-list');
    var MAX_FILES = 4;
    var MAX_SIZE = 10 * 1024 * 1024;
    var OK_TYPES = ['application/pdf', 'image/jpeg', 'image/png'];

    function renderList() {
      list.innerHTML = '';
      files.forEach(function (f, i) {
        var item = document.createElement('div');
        item.className = 'upload-item';
        var kb = f.size > 1024 * 1024
          ? (f.size / 1048576).toFixed(1) + ' Mo'
          : Math.round(f.size / 1024) + ' Ko';
        item.innerHTML = '<span class="ui-name"></span><span class="ui-size">' + kb + '</span>';
        item.querySelector('.ui-name').textContent = f.name;
        var del = document.createElement('button');
        del.type = 'button';
        del.textContent = '×';
        del.setAttribute('aria-label', 'Supprimer ' + f.name);
        del.addEventListener('click', function () {
          files.splice(i, 1);
          renderList();
        });
        item.appendChild(del);
        list.appendChild(item);
      });
    }

    function addFiles(fl) {
      var err = form.querySelector('[data-field="docs"] .error-msg');
      var bad = false;
      Array.prototype.forEach.call(fl, function (f) {
        if (files.length >= MAX_FILES) { bad = true; return; }
        if (f.size > MAX_SIZE || OK_TYPES.indexOf(f.type) === -1) { bad = true; return; }
        files.push(f);
      });
      form.querySelector('[data-field="docs"]').classList.toggle('has-error', bad);
      renderList();
    }

    zone.addEventListener('click', function () { fileInput.click(); });
    zone.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); }
    });
    fileInput.addEventListener('change', function () {
      addFiles(fileInput.files);
      fileInput.value = '';
    });
    ['dragover', 'dragleave', 'drop'].forEach(function (evt) {
      zone.addEventListener(evt, function (e) {
        e.preventDefault();
        zone.classList.toggle('dragover', evt === 'dragover');
        if (evt === 'drop') addFiles(e.dataTransfer.files);
      });
    });
  }

  /* ---------- Validation ---------- */
  function validate() {
    var ok = true;
    form.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
    form.querySelectorAll('[required]').forEach(function (input) {
      if (!input.value.trim()) {
        input.closest('.field').classList.add('has-error');
        ok = false;
      }
    });
    var email = form.querySelector('input[type="email"]');
    if (email && email.value.trim() && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value.trim())) {
      email.closest('.field').classList.add('has-error');
      ok = false;
    }
    var tel = form.querySelector('input[type="tel"]');
    if (tel && tel.value.trim() && !/^[0-9+ ().\/-]{7,20}$/.test(tel.value.trim())) {
      tel.closest('.field').classList.add('has-error');
      ok = false;
    }
    return ok;
  }

  /* ---------- Envoi ---------- */
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) {
      var firstErr = form.querySelector('.has-error');
      if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    var btn = form.querySelector('[type="submit"]');
    var btnText = btn.textContent;
    btn.disabled = true;
    btn.textContent = cfg.loading || '…';

    var done = function (res) {
      if (res.ok) {
        form.hidden = true;
        var success = document.getElementById('formSuccess');
        var refEl = document.getElementById('successRef');
        if (refEl) refEl.textContent = res.ref;
        success.hidden = false;
        success.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else {
        btn.disabled = false;
        btn.textContent = btnText;
        if (res.field) {
          var f = form.querySelector('[name="' + res.field + '"]');
          var wrap = f ? f.closest('.field') : form.querySelector('[data-field="' + res.field + '"]');
          if (wrap) wrap.classList.add('has-error');
        } else {
          alert(cfg.serverErr || 'Erreur');
        }
      }
    };
    var fail = function () {
      btn.disabled = false;
      btn.textContent = btnText;
      alert(cfg.serverErr || 'Erreur');
    };

    if (kind === 'candidature') {
      var fd = new FormData(form);
      fd.delete('docs');
      files.forEach(function (f) { fd.append('docs[]', f); });
      fetch(actionUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); }).then(done).catch(fail);
    } else {
      var payload = {};
      new FormData(form).forEach(function (v, k) { payload[k] = v; });
      fetch(actionUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
        .then(function (r) { return r.json(); }).then(done).catch(fail);
    }
  });
})();
