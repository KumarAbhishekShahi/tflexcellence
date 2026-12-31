/* Engineering Excellence · The Final Leap — page behaviour */
(function () {
  'use strict';
  var doc = document.documentElement;
  doc.classList.add('js');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }

  /* ---------- theme toggle ---------- */
  var themeBtn = $('#themeBtn');
  function currentTheme() {
    var t = doc.getAttribute('data-theme');
    if (t) return t;
    return (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
  }
  if (themeBtn) themeBtn.addEventListener('click', function () {
    var next = currentTheme() === 'dark' ? 'light' : 'dark';
    doc.setAttribute('data-theme', next);
    try { localStorage.setItem('ee-theme', next); } catch (e) {}
  });

  /* ---------- navigation: smooth scroll with header offset + scroll-spy ---------- */
  var nav = $('#siteNav');
  var chapters = $('#chapters');
  var links = chapters ? $$('a', chapters) : [];
  var lockUntil = 0;

  function headerOffset() { return (nav ? nav.offsetHeight : 0) + 12; }

  function centerLink(l) {
    if (!l || !chapters) return;
    var left = l.offsetLeft - (chapters.clientWidth - l.offsetWidth) / 2;
    // Scroll only the chapter strip sideways. Never call scrollIntoView here:
    // it would also scroll the page and cancel an in-progress smooth scroll.
    if (chapters.scrollTo) chapters.scrollTo({ left: Math.max(0, left), behavior: reduce ? 'auto' : 'smooth' });
    else chapters.scrollLeft = Math.max(0, left);
  }
  function setActive(id) {
    var active = null;
    links.forEach(function (l) {
      var on = l.getAttribute('href') === '#' + id;
      l.classList.toggle('on', on);
      if (on) { l.setAttribute('aria-current', 'true'); active = l; } else { l.removeAttribute('aria-current'); }
    });
    centerLink(active);
  }
  function goTo(id, push) {
    var t = document.getElementById(id);
    if (!t) return;
    var y = t.getBoundingClientRect().top + window.pageYOffset - (id === 'top' ? 0 : headerOffset());
    lockUntil = Date.now() + 1200;
    setActive(id);
    window.scrollTo({ top: Math.max(0, y), behavior: reduce ? 'auto' : 'smooth' });
    try { history[push ? 'pushState' : 'replaceState'](null, '', id === 'top' ? location.pathname + location.search : '#' + id); } catch (e) {}
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href^="#"]') : null;
    if (!a) return;
    var id = a.getAttribute('href').slice(1);
    if (!id || !document.getElementById(id)) return;
    e.preventDefault();
    goTo(id, true);
  });
  window.addEventListener('popstate', function () {
    var id = location.hash.slice(1) || 'top';
    if (document.getElementById(id)) goTo(id, false);
  });

  var sections = $$('main section[id]');
  function spy() {
    if (Date.now() < lockUntil) return;
    var line = headerOffset() + window.innerHeight * 0.25;
    var current = null;
    for (var i = 0; i < sections.length; i++) {
      if (sections[i].getBoundingClientRect().top <= line) current = sections[i].id;
    }
    if (current && current !== 'top' && links.some(function (l) { return l.getAttribute('href') === '#' + current; })) setActive(current);
    else if (!current || current === 'top') links.forEach(function (l) { l.classList.remove('on'); });
  }

  /* progress bar + back-to-top */
  var bar = $('#progressBar');
  var toTop = $('#toTop');
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      var h = document.documentElement.scrollHeight - window.innerHeight;
      if (bar) bar.style.width = (h > 0 ? (window.pageYOffset / h) * 100 : 0) + '%';
      if (toTop) toTop.hidden = window.pageYOffset < 900;
      spy();
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  if (toTop) toTop.addEventListener('click', function () { goTo('top', false); });
  if (location.hash && document.getElementById(location.hash.slice(1))) {
    window.addEventListener('load', function () { setTimeout(function () { goTo(location.hash.slice(1), false); }, 60); });
  }
  onScroll();

  /* ---------- generic tabs (product tour + personas) ---------- */
  function tabs(listSel, btnSel, attr, panelPrefix) {
    var list = $(listSel);
    if (!list) return;
    var btns = $$(btnSel, list);
    function show(key, focus) {
      btns.forEach(function (b) {
        var on = b.getAttribute(attr) === key;
        b.setAttribute('aria-selected', String(on));
        b.tabIndex = on ? 0 : -1;
        if (on && focus) b.focus();
        var p = document.getElementById(panelPrefix + b.getAttribute(attr));
        if (p) p.hidden = !on;
      });
    }
    list.addEventListener('click', function (e) {
      var b = e.target.closest(btnSel);
      if (b) show(b.getAttribute(attr));
    });
    list.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      var i = btns.indexOf(document.activeElement);
      if (i < 0) return;
      var n = btns[(i + (e.key === 'ArrowRight' ? 1 : btns.length - 1)) % btns.length];
      show(n.getAttribute(attr), true);
      e.preventDefault();
    });
    btns.forEach(function (b) { b.tabIndex = b.getAttribute('aria-selected') === 'true' ? 0 : -1; });
  }
  tabs('#tourTabs', '.tab', 'data-tour', 'tp-');
  tabs('#ptabs', '.ptab', 'data-p', 'pp-');

  /* ---------- metric explorer ---------- */
  var famgrid = $('#famgrid'), search = $('#msearch'), mgrid = $('#mgrid');
  var activeFam = null, expanded = false;
  function filterMetrics() {
    if (!mgrid) return;
    var q = (search && search.value || '').toLowerCase().trim();
    var cards = $$('.metric', mgrid), shown = 0;
    cards.forEach(function (c) {
      var ok = (!activeFam || c.getAttribute('data-f') === activeFam) && (!q || c.getAttribute('data-search').indexOf(q) !== -1);
      c.hidden = !ok;
      if (ok) shown++;
    });
    var cnt = $('#mcount'); if (cnt) cnt.textContent = shown + ' of ' + cards.length + ' metrics';
    var em = $('#mempty'); if (em) em.hidden = shown !== 0;
  }
  if (famgrid) famgrid.addEventListener('click', function (e) {
    var b = e.target.closest('.fam'); if (!b) return;
    activeFam = activeFam === b.getAttribute('data-f') ? null : b.getAttribute('data-f');
    $$('.fam', famgrid).forEach(function (x) { x.setAttribute('aria-pressed', String(x.getAttribute('data-f') === activeFam)); });
    filterMetrics();
  });
  if (search) search.addEventListener('input', filterMetrics);
  var expBtn = $('#expandAll');
  if (expBtn) expBtn.addEventListener('click', function () {
    expanded = !expanded;
    expBtn.textContent = expanded ? 'Collapse all breakdowns' : 'Expand all breakdowns';
    $$('.metric details', mgrid).forEach(function (d) { d.open = expanded; });
  });

  /* ---------- DORA band calculator ---------- */
  function bandDF(d) { return d > 1 ? 'elite' : (d >= 1 / 7 ? 'high' : 'med'); }
  function bandLT(h) { return h < 24 ? 'elite' : (h <= 168 ? 'high' : 'med'); }
  function bandCFR(c) { return c < 15 ? 'elite' : (c <= 30 ? 'high' : 'med'); }
  function bandMT(h) { return h < 1 ? 'elite' : (h <= 24 ? 'high' : 'med'); }
  var BL = { elite: ['Elite', 'b-elite'], high: ['High', 'b-high'], med: ['Medium / Low', 'b-med'] };
  function bandHTML(k) { return '<span class="band ' + BL[k][1] + '">' + BL[k][0] + '</span>'; }
  function fmtH(h) { return h < 1 ? Math.round(h * 60) + ' min' : (h < 48 ? h.toFixed(1) + ' h' : (h / 24).toFixed(1) + ' days'); }
  var sDF = $('#sDF'), sLT = $('#sLT'), sCFR = $('#sCFR'), sMT = $('#sMT');
  var bandDefaults = sDF ? [sDF.value, sLT.value, sCFR.value, sMT.value] : null;
  function calcBands() {
    if (!sDF) return;
    var df = Math.pow(10, +sDF.value), lt = Math.pow(10, +sLT.value), cfr = +sCFR.value, mt = Math.pow(10, +sMT.value);
    $('#oDF').textContent = df >= 1 ? df.toFixed(1) + ' / day' : (df * 7 >= 1 ? (df * 7).toFixed(1) + ' / week' : (df * 30).toFixed(1) + ' / month');
    $('#oLT').textContent = fmtH(lt);
    $('#oCFR').textContent = cfr.toFixed(1) + '%';
    $('#oMT').textContent = fmtH(mt);
    var b = [bandDF(df), bandLT(lt), bandCFR(cfr), bandMT(mt)];
    $('#bDF').innerHTML = bandHTML(b[0]); $('#bLT').innerHTML = bandHTML(b[1]);
    $('#bCFR').innerHTML = bandHTML(b[2]); $('#bMT').innerHTML = bandHTML(b[3]);
    var rank = { elite: 2, high: 1, med: 0 };
    var worst = b.reduce(function (a, x) { return rank[x] < rank[a] ? x : a; }, 'elite');
    $('#overall').style.background = worst === 'elite' ? 'var(--good)' : (worst === 'high' ? 'var(--blue)' : 'var(--warn)');
    $('#ovB').textContent = BL[worst][0];
    var names = ['deployment frequency', 'lead time', 'change failure rate', 'time to restore'];
    var weak = b.map(function (x, i) { return rank[x] === rank[worst] ? names[i] : null; }).filter(Boolean);
    $('#ovT').textContent = worst === 'elite' ? 'Sustained high delivery speed with low operational risk.' : 'Your constraint: ' + weak.join(', ') + '. Engineering Excellence pairs it with the leading signals that explain it.';
  }
  [sDF, sLT, sCFR, sMT].forEach(function (s) { if (s) s.addEventListener('input', calcBands); });
  var bReset = $('#bandReset');
  if (bReset) bReset.addEventListener('click', function () {
    [sDF, sLT, sCFR, sMT].forEach(function (s, i) { s.value = bandDefaults[i]; });
    calcBands();
  });
  calcBands();

  /* ---------- ROI calculator ---------- */
  function val(id) { var el = document.getElementById(id); var v = el ? parseFloat(el.value) : 0; return isFinite(v) ? v : 0; }
  function money(x) {
    var c = ($('#rCur') || {}).value || 'USD';
    try {
      return new Intl.NumberFormat(c === 'INR' ? 'en-IN' : 'en-US', { style: 'currency', currency: c, maximumFractionDigits: 0, notation: x >= 1e7 && c !== 'INR' ? 'compact' : 'standard' }).format(x);
    } catch (e) { return Math.round(x).toLocaleString(); }
  }
  function calcROI() {
    if (!$('#roiTotal')) return;
    var eng = val('rEng'), cost = val('rCost'), lost = val('rLost') / 100, rec = val('rRec') / 100;
    $('#oLost').textContent = Math.round(lost * 100) + '%';
    $('#oRec').textContent = Math.round(rec * 100) + '%';
    $('#oMttr').textContent = Math.round(val('rMttr')) + '%';
    var cap = eng * cost * lost * rec, fte = eng * lost * rec;
    var hrs = val('rInc') * 12 * val('rHrs') * (val('rMttr') / 100);
    var down = hrs * val('rDown');
    var total = cap + down;
    $('#roiCap').textContent = money(cap);
    $('#roiFte').textContent = '≈ ' + fte.toFixed(1) + ' engineers of capacity';
    $('#roiDown').textContent = money(down);
    $('#roiHrs').textContent = '≈ ' + Math.round(hrs).toLocaleString() + ' downtime hours avoided';
    $('#roiTotal').textContent = money(total);
    $('#roiBarCap').style.width = (total > 0 ? cap / total * 100 : 50) + '%';
    $('#roiBarDown').style.width = (total > 0 ? down / total * 100 : 50) + '%';
  }
  /* switch cost defaults when the currency changes, unless the visitor typed their own */
  var CUR_DEF = { USD: [120000, 5000], INR: [2500000, 400000], EUR: [110000, 4500], GBP: [95000, 4000] };
  var curSel = $('#rCur'), prevCur = curSel ? curSel.value : 'USD';
  if (curSel) curSel.addEventListener('change', function () {
    var c = $('#rCost'), d = $('#rDown'), was = CUR_DEF[prevCur], now = CUR_DEF[curSel.value];
    if (was && now) {
      if (+c.value === was[0]) c.value = now[0];
      if (+d.value === was[1]) d.value = now[1];
    }
    prevCur = curSel.value;
    calcROI();
  });
  ['rCur', 'rEng', 'rCost', 'rLost', 'rRec', 'rInc', 'rHrs', 'rDown', 'rMttr'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) { el.addEventListener('input', calcROI); el.addEventListener('change', calcROI); }
  });
  calcROI();

  /* ---------- reveal + animated charts ---------- */
  var revealSel = '.ch-head, .prob, .stepcard, .stage, .link, .metric, .ben, .dz, .fact, .ref, .fw, .ms, .sc, .tenet, .eg, .offer, .sh';
  var animSel = '.scen, .evi-chart, .logbars';
  if ('IntersectionObserver' in window && !reduce) {
    $$(revealSel).forEach(function (el) { el.classList.add('reveal'); });
    $$(animSel).forEach(function (el) { el.classList.add('animate'); });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    $$('.reveal, .animate').forEach(function (el) { io.observe(el); });
    // Safety: never leave content hidden (e.g. print, very tall screens).
    setTimeout(function () { $$('.reveal, .animate').forEach(function (el) { if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('in'); }); }, 400);
  }
  if (reduce) { $$('svg').forEach(function (s) { try { s.pauseAnimations(); } catch (e) {} }); }

  /* hero count-up */
  if (!reduce) {
    $$('[data-count]').forEach(function (el) {
      var end = +el.getAttribute('data-count'), start = null;
      function step(ts) {
        if (!start) start = ts;
        var p = Math.min(1, (ts - start) / 900);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });
  }

  /* ---------- copy email / phone ---------- */
  var toast = $('#toast'), toastT;
  function showToast(msg) {
    if (!toast) return;
    toast.textContent = msg; toast.hidden = false;
    clearTimeout(toastT); toastT = setTimeout(function () { toast.hidden = true; }, 2200);
  }
  $$('.copyable').forEach(function (el) {
    el.setAttribute('tabindex', '0');
    el.setAttribute('role', 'button');
    el.setAttribute('title', 'Copy');
    function copy() {
      var t = el.getAttribute('data-copy');
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(t).then(function () { showToast('Copied ' + t); }, function () { selectText(el); });
      } else { selectText(el); }
    }
    el.addEventListener('click', copy);
    el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); copy(); } });
  });
  function selectText(el) {
    var r = document.createRange(); r.selectNodeContents(el);
    var s = window.getSelection(); s.removeAllRanges(); s.addRange(r);
    showToast('Selected. Press Ctrl+C to copy.');
  }

  /* ---------- lead form: inline validation ---------- */
  var form = $('#leadForm');
  if (form) form.addEventListener('submit', function (e) {
    var bad = null;
    ['lf-name', 'lf-email', 'lf-company'].forEach(function (id) {
      var el = document.getElementById(id);
      var ok = el.value.trim() !== '' && (el.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim()));
      el.closest('.field').classList.toggle('invalid', !ok);
      if (!ok && !bad) bad = el;
    });
    if (bad) { e.preventDefault(); bad.focus(); showToast('Please complete the highlighted fields.'); return; }
    var btn = form.querySelector('button[type=submit]');
    if (btn) { btn.disabled = true; btn.textContent = 'Sending…'; }
  });
})();
