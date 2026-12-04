(function () {
  'use strict';

  var dataNode = document.getElementById('zheyan-intro-data');
  var intro = document.getElementById('as-intro');
  if ((!window.zheyanIntroData && !dataNode) || !intro) return;

  var cfg;
  try { cfg = window.zheyanIntroData || JSON.parse(dataNode.textContent); } catch (e) { return; }

  var frequency = cfg.frequency || 'session';
  var seen = false;
  var KEY = 'zheyan-intro-seen';
  try {
    if (frequency === 'once') seen = localStorage.getItem(KEY) === '1';
    else if (frequency === 'session') seen = sessionStorage.getItem(KEY) === '1';
  } catch (e) {}

  if (seen) return;

  intro.hidden = false;
  document.body.classList.add('as-intro-open');

  var frame = intro.querySelector('[data-intro-frame]');
  var photos = Array.prototype.slice.call(intro.querySelectorAll('.as-intro-photos img'));
  var index = 0;
  var timer = null;
  var speed = Math.max(60, parseInt(cfg.speed, 10) || 160);

  function show(i) {
    index = i;
    photos.forEach(function (img, j) {
      img.classList.toggle('is-active', j === i);
    });
  }

  function start() {
    if (photos.length < 2 || timer) return;
    timer = window.setInterval(function () {
      show((index + 1) % photos.length);
    }, speed);
  }

  function stop() {
    if (timer) window.clearInterval(timer);
    timer = null;
    if (photos.length) show(0);
  }

  if (frame) {
    frame.addEventListener('mouseenter', start);
    frame.addEventListener('mouseleave', stop);
    frame.addEventListener('touchstart', function () {
      if (photos.length > 1) show((index + 1) % photos.length);
    }, { passive: true });
  }

  function close() {
    try {
      if (frequency === 'once') localStorage.setItem(KEY, '1');
      else if (frequency === 'session') sessionStorage.setItem(KEY, '1');
    } catch (e) {}
    if (timer) window.clearInterval(timer);
    intro.classList.add('is-closing');
    window.setTimeout(function () {
      intro.hidden = true;
      document.body.classList.remove('as-intro-open');
    }, 330);
  }

  var langWrap = intro.querySelector('.as-intro-lang-wrap');
  var langBtn = intro.querySelector('[data-intro-lang]');
  var langMenu = intro.querySelector('[data-intro-lang-menu]');
  var langCurrent = intro.querySelector('[data-intro-lang-current]');

  function closeLangMenu() {
    if (!langMenu || langMenu.hidden) return;
    langMenu.hidden = true;
    if (langWrap) langWrap.classList.remove('is-open');
    if (langBtn) langBtn.setAttribute('aria-expanded', 'false');
  }

  if (langBtn && langMenu) {
    langBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var willOpen = langMenu.hidden;
      langMenu.hidden = !willOpen;
      if (langWrap) langWrap.classList.toggle('is-open', willOpen);
      langBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
    langMenu.addEventListener('click', function (e) {
      var item = e.target.closest('button[data-lang]');
      if (!item) return;
      e.stopPropagation();
      Array.prototype.forEach.call(langMenu.querySelectorAll('button'), function (b) {
        b.classList.toggle('is-active', b === item);
      });
      if (langCurrent) langCurrent.textContent = item.getAttribute('data-short') || '中';
      try { localStorage.setItem('zheyan-intro-lang', item.getAttribute('data-lang')); } catch (err) {}
      closeLangMenu();
    });
    document.addEventListener('click', function (e) {
      if (langWrap && !langWrap.contains(e.target)) closeLangMenu();
    });
  }

  var theme = intro.querySelector('[data-intro-theme]');
  if (theme) {
    var syncTheme = function () {
      var light = document.documentElement.getAttribute('data-theme') === 'light';
      theme.classList.toggle('is-sun', light);
      theme.classList.toggle('show-sun', light);
      theme.setAttribute('aria-pressed', light ? 'true' : 'false');
    };
    syncTheme();
    theme.addEventListener('click', function (e) {
      e.stopPropagation();
      var next = window.zheyanThemeSwitch
        ? window.zheyanThemeSwitch(e.clientX, e.clientY)
        : (function () {
            var root = document.documentElement;
            var n = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', n);
            try { localStorage.setItem('zheyan-theme', n); } catch (err) {}
            return n;
          })();
      var sun = next === 'light';
      theme.classList.toggle('is-sun', sun);
      theme.setAttribute('aria-pressed', sun ? 'true' : 'false');
      window.setTimeout(function () { theme.classList.toggle('show-sun', sun); }, 180);
    });
  }

  intro.addEventListener('click', function (e) {
    if (e.target.closest('a, [data-intro-theme], [data-intro-lang], [data-intro-lang-menu]')) return;
    closeLangMenu();
    close();
  });

  var enter = intro.querySelector('[data-intro-enter]');
  if (enter) enter.addEventListener('click', close);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && langMenu && !langMenu.hidden) {
      closeLangMenu();
      return;
    }
    if (e.key === 'Escape') close();
  });
})();
