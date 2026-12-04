(function () {
  'use strict';

  /* ---------- Day / night theme ---------- */
  var root = document.documentElement;
  var saved = null;
  try { saved = localStorage.getItem('zheyan-theme'); } catch (e) {}
  if (!saved) {
    saved = window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
  }
  root.setAttribute('data-theme', saved);

  function applyTheme(next) {
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('zheyan-theme', next); } catch (e) {}
    document.dispatchEvent(new CustomEvent('zheyan:themechange', { detail: next }));
  }

  /* Circular reveal from the click position; shared by the cover and site toggle. */
  window.zheyanThemeSwitch = function (x, y) {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    var px = typeof x === 'number' ? x : window.innerWidth / 2;
    var py = typeof y === 'number' ? y : window.innerHeight / 2;
    var radius = Math.hypot(
      Math.max(px, window.innerWidth - px),
      Math.max(py, window.innerHeight - py)
    );
    if (document.startViewTransition && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      var transition = document.startViewTransition(function () { applyTheme(next); });
      transition.ready.then(function () {
        document.documentElement.animate({
          clipPath: [
            'circle(0px at ' + px + 'px ' + py + 'px)',
            'circle(' + radius + 'px at ' + px + 'px ' + py + 'px)'
          ]
        }, {
          duration: 620,
          easing: 'cubic-bezier(.4, 0, .2, 1)',
          pseudoElement: '::view-transition-new(root)'
        });
      }).catch(function () { applyTheme(next); });
    } else {
      var veil = document.createElement('div');
      veil.style.cssText = 'position:fixed;inset:0;z-index:100000;pointer-events:none;background:var(--bg);border-radius:0;clip-path:circle(0px at ' + px + 'px ' + py + 'px);transition:clip-path .62s cubic-bezier(.4,0,.2,1)';
      document.body.appendChild(veil);
      window.requestAnimationFrame(function () {
        veil.style.clipPath = 'circle(' + radius + 'px at ' + px + 'px ' + py + 'px)';
      });
      applyTheme(next);
      window.setTimeout(function () { if (veil.parentNode) veil.parentNode.removeChild(veil); }, 680);
    }
    return next;
  };

  /* ---------- Header theme slider (same style as the cover) ---------- */
  var themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    var syncHeaderTheme = function (next) {
      var light = (next || root.getAttribute('data-theme')) === 'light';
      themeToggle.classList.toggle('is-sun', light);
      themeToggle.classList.toggle('show-sun', light);
      themeToggle.setAttribute('aria-pressed', light ? 'true' : 'false');
    };
    syncHeaderTheme();
    document.addEventListener('zheyan:themechange', function (e) {
      syncHeaderTheme(e.detail);
    });
    themeToggle.addEventListener('click', function (e) {
      var next = window.zheyanThemeSwitch(e.clientX, e.clientY);
      var sun = next === 'light';
      themeToggle.classList.toggle('is-sun', sun);
      themeToggle.setAttribute('aria-pressed', sun ? 'true' : 'false');
      window.setTimeout(function () { themeToggle.classList.toggle('show-sun', sun); }, 180);
    });
  }

  /* ---------- Header language pill + dropdown ---------- */
  var langToggle = document.getElementById('lang-toggle');
  var langMenu = document.getElementById('header-lang-menu');
  var langWrap = document.querySelector('.header-lang-wrap');
  var langCurrent = document.querySelector('[data-header-lang-current]');
  if (langToggle && langMenu) {
    var closeLangMenu = function () {
      langMenu.hidden = true;
      if (langWrap) langWrap.classList.remove('is-open');
      langToggle.setAttribute('aria-expanded', 'false');
    };
    langToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var willOpen = langMenu.hidden;
      langMenu.hidden = !willOpen;
      if (langWrap) langWrap.classList.toggle('is-open', willOpen);
      langToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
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
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeLangMenu();
    });
    try {
      var savedLang = localStorage.getItem('zheyan-intro-lang');
      if (savedLang) {
        var savedBtn = langMenu.querySelector('button[data-lang="' + savedLang + '"]');
        if (savedBtn) {
          Array.prototype.forEach.call(langMenu.querySelectorAll('button'), function (b) {
            b.classList.toggle('is-active', b === savedBtn);
          });
          if (langCurrent) langCurrent.textContent = savedBtn.getAttribute('data-short') || '中';
        }
      }
    } catch (e) {}
  }

  /* ---------- Hero: copy email on click ---------- */
  var copyBtns = document.querySelectorAll('[data-copy]');
  copyBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var email = btn.getAttribute('data-copy');
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(email).then(function () {
          var ico = btn.querySelector('.soc-ico');
          var old = ico.textContent;
          ico.textContent = '✓';
          setTimeout(function () { ico.textContent = old; }, 1200);
        });
      } else {
        window.location.href = 'mailto:' + email;
      }
    });
  });

  /* ---------- Series shelf: hover progress, then expand ---------- */
  var shelfCards = document.querySelectorAll('.shelf-card');
  var shelfTimer = null;

  function expand(card) {
    shelfCards.forEach(function (c) { c.classList.remove('is-active', 'is-hovering'); });
    card.classList.add('is-active');
  }

  shelfCards.forEach(function (card) {
    card.addEventListener('mouseenter', function () {
      if (card.classList.contains('is-active')) return;
      clearTimeout(shelfTimer);
      card.classList.add('is-hovering');
      shelfTimer = setTimeout(function () { expand(card); }, 600);
    });
    card.addEventListener('mouseleave', function () {
      clearTimeout(shelfTimer);
      if (!card.classList.contains('is-active')) card.classList.remove('is-hovering');
    });
    // Cards are real links: clicking navigates to the configured target.
    // (Hover still drives the expand animation on pointer devices.)
  });

  /* ---------- Works filter chips ---------- */
  var filters = document.querySelectorAll('#work-filters .filter');
  var cards = document.querySelectorAll('#work-grid .photo');

  function applyFilter(tag) {
    cards.forEach(function (card) {
      var tags = (card.getAttribute('data-tag') || '').split(/\s+/);
      var show = tag === 'all' || tags.indexOf(tag) !== -1;
      card.style.display = show ? '' : 'none';
    });
    filters.forEach(function (btn) {
      btn.classList.toggle('active', btn.getAttribute('data-filter') === tag);
    });
  }

  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var tag = btn.getAttribute('data-filter');
      applyFilter(tag);
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', '#tag=' + tag);
      }
    });
  });

  function filterFromHash() {
    var m = window.location.hash.match(/tag=([^&]+)/);
    if (m) applyFilter(decodeURIComponent(m[1]));
  }
  window.addEventListener('hashchange', filterFromHash);
  filterFromHash();

  /* ---------- Centred work lightbox ---------- */
  var modal = document.getElementById('as-modal');
  var payload = window.zheyanModalData || {};
  var dataNode = document.getElementById('zheyan-modal-data');
  if (!window.zheyanModalData && dataNode) {
    try { payload = JSON.parse(dataNode.textContent) || {}; } catch (e) { payload = {}; }
  }

  var els = {};
  var defaultX = '';
  var state = { id: null, index: 0 };

  if (modal) {
    els = {
      img:    modal.querySelector('.as-stage-img'),
      title:  modal.querySelector('.as-modal-title'),
      num:    modal.querySelector('.as-num'),
      series: modal.querySelector('.as-series'),
      thumbs: modal.querySelector('.as-thumbs'),
      prompt: modal.querySelector('.as-prompt-text'),
      x:      modal.querySelector('.as-x-card')
    };
    defaultX = els.x ? els.x.href : '';

    modal.querySelector('[data-prev]').addEventListener('click', function () {
      state.index--;
      renderLightbox();
    });
    modal.querySelector('[data-next]').addEventListener('click', function () {
      state.index++;
      renderLightbox();
    });
  }

  function copyText(text, btn) {
    var old = btn.innerHTML;
    function done() {
      btn.textContent = '已复制 ✓';
      setTimeout(function () { btn.innerHTML = old; }, 1400);
    }
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      document.body.removeChild(ta);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done, fallback);
    } else {
      fallback();
    }
  }

  function renderLightbox() {
    if (!modal) return;
    var item = payload[state.id];
    if (!item || !item.images || !item.images.length) return;

    var images = item.images;
    state.index = (state.index % images.length + images.length) % images.length;
    var current = images[state.index];

    els.img.src = current.full;
    els.img.alt = item.title || '';
    els.title.textContent = item.title || '';
    els.num.textContent = item.num ? item.num + ' / ' + item.total : '';
    els.series.textContent = item.series || '';
    if (els.x) els.x.href = item.x || defaultX;

    els.thumbs.innerHTML = '';
    images.forEach(function (image, i) {
      var btn = document.createElement('button');
      btn.type = 'button';
      if (i === state.index) btn.className = 'is-current';
      btn.setAttribute('aria-label', '第 ' + (i + 1) + ' 张');
      var thumb = document.createElement('img');
      thumb.src = image.thumb;
      thumb.alt = '';
      btn.appendChild(thumb);
      btn.addEventListener('click', function () {
        state.index = i;
        renderLightbox();
      });
      els.thumbs.appendChild(btn);
    });

    var prompt = (item.prompt || '').trim();
    modal.classList.toggle('is-noprompt', !prompt);
    els.prompt.value = prompt;
  }

  function openLightbox(id, index) {
    if (!modal || !payload[id]) return false;
    state.id = id;
    state.index = parseInt(index, 10) || 0;
    renderLightbox();
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('as-modal-open');
    return true;
  }

  function closeLightbox() {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('as-modal-open');
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest ? e.target.closest('[data-modal-id]') : null;
    if (trigger) {
      if (openLightbox(trigger.getAttribute('data-modal-id'), trigger.getAttribute('data-modal-index'))) {
        e.preventDefault();
      }
      return;
    }
    if (e.target.closest && e.target.closest('[data-close]')) {
      closeLightbox();
      return;
    }
    var copyBtn = e.target.closest ? e.target.closest('[data-copy-prompt]') : null;
    if (copyBtn) {
      var wrap = copyBtn.closest('.as-prompt-wrap, .as-single-prompt');
      var area = wrap ? wrap.querySelector('textarea') : null;
      if (area && area.value) copyText(area.value, copyBtn);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (!modal || !modal.classList.contains('is-open')) return;
    if (e.key === 'Escape') {
      closeLightbox();
    } else if (e.key === 'ArrowLeft') {
      state.index--;
      renderLightbox();
    } else if (e.key === 'ArrowRight') {
      state.index++;
      renderLightbox();
    }
  });

  /* ---------- Cooperation form modal ---------- */
  var coopModal = document.getElementById('as-coop-modal');
  var coopOpeners = document.querySelectorAll('[data-coop-open]');
  var coopCfg = window.zheyanCoopData || {};
  var coopDataNode = document.getElementById('zheyan-coop-data');
  if (!window.zheyanCoopData && coopDataNode) {
    try { coopCfg = JSON.parse(coopDataNode.textContent) || {}; } catch (e) { coopCfg = {}; }
  }

  function initCoop() {
    if (!coopModal) return;
    var select = coopModal.querySelector('#as-coop-type');
    if (!select) return;
    var types = Array.isArray(coopCfg.types) ? coopCfg.types : ['AI 插画艺术'];
    select.innerHTML = '';
    types.forEach(function (label) {
      var opt = document.createElement('option');
      opt.value = label;
      opt.textContent = label;
      select.appendChild(opt);
    });
  }

  function openCoop() {
    if (!coopModal) return;
    initCoop();
    coopModal.classList.add('is-open');
    coopModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('as-coop-open');
  }

  function closeCoop() {
    if (!coopModal) return;
    coopModal.classList.remove('is-open');
    coopModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('as-coop-open');
  }

  coopOpeners.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      openCoop();
    });
  });

  var coopSummary = null;
  if (coopModal) {
    var coopForm = coopModal.querySelector('#as-coop-form');
    var coopIdea = coopModal.querySelector('#as-coop-idea');
    var coopResult = coopModal.querySelector('#as-coop-result');
    coopSummary = coopModal.querySelector('#as-coop-summary');

    if (coopIdea) {
      coopIdea.addEventListener('input', function () {
        if ((coopIdea.value || '').trim()) coopIdea.classList.remove('has-error');
      });
    }

    if (coopForm) {
      coopForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var idea = (coopIdea && coopIdea.value || '').trim();
        if (!idea) {
          if (coopIdea) {
            coopIdea.classList.add('has-error');
            coopIdea.focus();
          }
          return;
        }
        if (coopIdea) coopIdea.classList.remove('has-error');

        var type = coopModal.querySelector('#as-coop-type').value || '';
        var time = (coopModal.querySelector('#as-coop-time').value || '').trim();
        var budget = (coopModal.querySelector('#as-coop-budget').value || '').trim();
        var greeting = coopCfg.greeting || '你好 ZHEYAN, 我想聊聊一个合作想法。';
        var closing = coopCfg.closing || '麻烦你看看这个想法可以怎样实现~';

        coopSummary.value = [
          greeting,
          '',
          '合作方向:' + type,
          '具体想法:' + idea,
          '希望完成时间:' + time,
          '预算范围:' + budget,
          '',
          closing
        ].join('\n');

        if (coopResult) {
          coopResult.hidden = false;
          coopResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      });
    }
  }

  document.addEventListener('click', function (e) {
    if (!coopModal) return;
    if (e.target.closest && e.target.closest('[data-coop-close]')) {
      closeCoop();
      return;
    }
    if (e.target.closest && e.target.closest('[data-coop-copy]')) {
      var btn = e.target.closest('[data-coop-copy]');
      if (coopSummary && coopSummary.value) copyText(coopSummary.value, btn);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && coopModal && coopModal.classList.contains('is-open')) {
      closeCoop();
    }
  });
})();
