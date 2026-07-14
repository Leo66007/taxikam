/* Taxi Kam — interactions globales */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* En-tête : trait au scroll (IntersectionObserver, pas de listener scroll) */
  var header = document.getElementById('siteHeader');
  if (header) {
    var sentinel = document.createElement('div');
    sentinel.style.cssText = 'position:absolute;top:0;height:10px;width:1px;pointer-events:none;';
    document.body.prepend(sentinel);
    new IntersectionObserver(function (entries) {
      header.classList.toggle('scrolled', !entries[0].isIntersecting);
    }).observe(sentinel);
  }

  /* Menu mobile */
  var toggle = document.getElementById('navToggle');
  var menu = document.getElementById('mobileMenu');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      menu.hidden = open;
      document.body.style.overflow = open ? '' : 'hidden';
    });
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        toggle.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        document.body.style.overflow = '';
      }
    });
  }

  /* Révélations au scroll */
  var revealed = document.querySelectorAll('.rv');
  if (revealed.length && !reduceMotion && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.18, rootMargin: '0px 0px -40px 0px' });
    revealed.forEach(function (el) { io.observe(el); });
  } else {
    revealed.forEach(function (el) { el.classList.add('in'); });
  }

  /* Steppers (passagers) */
  document.querySelectorAll('.stepper').forEach(function (st) {
    var out = st.querySelector('output');
    var input = st.querySelector('input[type="hidden"]');
    var min = parseInt(st.dataset.min || '1', 10);
    var max = parseInt(st.dataset.max || '8', 10);
    var minus = st.querySelector('[data-step="-1"]');
    var plus = st.querySelector('[data-step="1"]');
    function set(v) {
      v = Math.min(max, Math.max(min, v));
      out.textContent = v;
      if (input) input.value = v;
      minus.disabled = v <= min;
      plus.disabled = v >= max;
    }
    st.addEventListener('click', function (e) {
      var b = e.target.closest('button[data-step]');
      if (b) set(parseInt(out.textContent, 10) + parseInt(b.dataset.step, 10));
    });
    set(parseInt(out.textContent, 10) || min);
  });
})();
