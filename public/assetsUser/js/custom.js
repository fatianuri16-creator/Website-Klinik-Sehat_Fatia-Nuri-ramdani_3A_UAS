/*
 * Health — free Bootstrap 5 template by uiCookies (https://uicookies.com)
 * Vanilla JavaScript. No jQuery, no plugins.
 */
(function () {
  'use strict';

  function initLoader() {
    var loader = document.getElementById('probootstrap-loader');
    if (!loader) return;
    function hide() { loader.classList.remove('show'); }
    window.addEventListener('load', function () { setTimeout(hide, 400); });
    setTimeout(hide, 3000);
  }

  function initAnimations() {
    var items = document.querySelectorAll('.probootstrap-animate');
    if (!items.length) return;
    if (!('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('fadeInUp', 'animated', 'probootstrap-animated'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry, k) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        observer.unobserve(el);
        setTimeout(function () { el.classList.add('fadeInUp', 'animated', 'probootstrap-animated'); }, k * 100);
      });
    }, { rootMargin: '0px 0px -5% 0px' });
    items.forEach(function (el) { observer.observe(el); });
  }

  function initCounters() {
    var numbers = document.querySelectorAll('.probootstrap-number');
    if (!numbers.length || !('IntersectionObserver' in window)) return;
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        observer.unobserve(el);
        var target = parseInt(el.getAttribute('data-number'), 10) || 0;
        var start = null;
        var duration = 2000;
        function step(ts) {
          if (!start) start = ts;
          var progress = Math.min((ts - start) / duration, 1);
          el.textContent = Math.floor(progress * target).toLocaleString('en-US');
          if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.4 });
    numbers.forEach(function (el) { observer.observe(el); });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initLoader();
    initAnimations();
    initCounters();
  });
})();
