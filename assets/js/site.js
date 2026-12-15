/* Soul Economy – drobná interaktivita bez frameworku */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* Hlavička: průhledná nahoře, plná po odscrollování */
  var header = $('.js-header');
  var SOLID = ['border-border/60', 'bg-background/75', 'backdrop-blur-xl'];
  var CLEAR = ['border-transparent', 'bg-transparent'];
  function onScroll() {
    if (!header) return;
    var solid = window.scrollY > 24 || !$('#mobile-menu').hidden;
    SOLID.forEach(function (c) { header.classList.toggle(c, solid); });
    CLEAR.forEach(function (c) { header.classList.toggle(c, !solid); });
  }
  window.addEventListener('scroll', onScroll, { passive: true });

  /* Mobilní menu */
  var toggle = $('.js-menu-toggle');
  var menu = $('#mobile-menu');
  var ICON_MENU = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>';
  var ICON_X = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>';
  function setMenu(open) {
    menu.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Zavřít menu' : 'Otevřít menu');
    toggle.innerHTML = open ? ICON_X : ICON_MENU;
    onScroll();
  }
  if (toggle && menu) {
    toggle.addEventListener('click', function () { setMenu(menu.hidden); });
    $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) setMenu(false); });
  }
  onScroll();

  /* Karusel lektorů (nativní scroll-snap + šipky) */
  $$('.js-carousel').forEach(function (sec) {
    var track = $('.js-track', sec);
    var prev = $('[data-carousel="prev"]', sec);
    var next = $('[data-carousel="next"]', sec);
    if (!track) return;
    function step() { var item = track.children[0]; return item ? item.getBoundingClientRect().width : track.clientWidth; }
    function update() {
      var max = track.scrollWidth - track.clientWidth - 2;
      if (prev) prev.disabled = track.scrollLeft <= 2;
      if (next) next.disabled = track.scrollLeft >= max;
    }
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  /* Filtr referencí */
  var fbtns = $$('[data-filter]');
  if (fbtns.length) {
    var ON = ['bg-primary', 'text-primary-foreground', 'shadow-md'];
    var OFF = ['bg-white/5', 'text-foreground/80', 'hover:bg-white/10', 'hover:text-white'];
    fbtns.forEach(function (b) {
      b.setAttribute('aria-pressed', b.dataset.filter === 'all' ? 'true' : 'false');
      b.addEventListener('click', function () {
        var f = b.dataset.filter;
        fbtns.forEach(function (x) {
          var on = x === b;
          ON.forEach(function (c) { x.classList.toggle(c, on); });
          OFF.forEach(function (c) { x.classList.toggle(c, !on); });
          x.setAttribute('aria-pressed', String(on));
        });
        $$('[data-cat]').forEach(function (card) {
          card.hidden = !(f === 'all' || card.dataset.cat === f);
        });
      });
    });
  }

  /* Cookies – souhlas uložený v localStorage */
  var KEY = 'se-consent-v1';
  var banner = $('#cookie-banner');
  var modal = $('#cookie-modal');
  function read() { try { return JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) { return null; } }
  function apply(c) {
    if (c && c.analytics && window.SE_GA4 && !window.__ga) {
      window.__ga = true;
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(window.SE_GA4);
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', window.SE_GA4, { anonymize_ip: true });
    }
  }
  function save(c) {
    c.ts = Date.now();
    try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {}
    if (banner) banner.hidden = true;
    if (modal) modal.hidden = true;
    apply(c);
  }
  function openModal() {
    var c = read() || {};
    $('[name="analytics"]', modal).checked = !!c.analytics;
    $('[name="marketing"]', modal).checked = !!c.marketing;
    modal.hidden = false;
  }
  var consent = read();
  if (banner && !consent) banner.hidden = false;
  apply(consent);
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-cookie],[data-cookie-settings]');
    if (!t) { if (e.target === modal) modal.hidden = true; return; }
    var a = t.hasAttribute('data-cookie-settings') ? 'settings' : t.getAttribute('data-cookie');
    if (a === 'all') save({ analytics: true, marketing: true });
    else if (a === 'necessary') save({ analytics: false, marketing: false });
    else if (a === 'settings') openModal();
    else if (a === 'close') modal.hidden = true;
    else if (a === 'save') save({ analytics: $('[name="analytics"]', modal).checked, marketing: $('[name="marketing"]', modal).checked });
  });

  /* ---------- měření (GA4 jen po souhlasu; bez souhlasu se nic neodesílá) ---------- */
  function track(name, params) {
    if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a, button');
    if (!a) return;
    var href = a.getAttribute('href') || '';
    if (href.indexOf('tel:') === 0) track('contact_click', { method: 'phone', page: location.pathname });
    else if (href.indexOf('mailto:') === 0) track('contact_click', { method: 'email', page: location.pathname });
    if (a.dataset.cta) track('cta_click', { cta: a.dataset.cta, page: location.pathname });
  });
  var form = $('#poptavka');
  if (form) form.addEventListener('submit', function () {
    var ch = form.querySelector('input[name=interest]:checked'); track('form_submit', { interest: ch ? ch.value : '', page: location.pathname });
  });
  if ($('[data-lead-sent]')) {
    // gtag se načítá asynchronně – počkáme na něj
    var tries = 0, t = setInterval(function () {
      if (typeof window.gtag === 'function' || ++tries > 20) { clearInterval(t); track('generate_lead', { page: location.pathname }); }
    }, 250);
  }

  /* ---------- tlačítka s tématem předvyplní formulář ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-topic]');
    if (!b || !form) return;
    var val = b.dataset.topic, list = form.querySelector('.se-choice-list'), radio = null;
    $$('input[name=interest]', form).forEach(function (r) { if (r.value === val) radio = r; });
    if (!radio && list) {
      var lab = document.createElement('label'); lab.className = 'se-choice se-choice-wide';
      radio = document.createElement('input'); radio.type = 'radio'; radio.name = 'interest'; radio.value = val;
      var sp = document.createElement('span'); sp.textContent = val;
      lab.appendChild(radio); lab.appendChild(sp); list.insertBefore(lab, list.firstChild);
    }
    if (radio) radio.checked = true;
    setTimeout(function () { form.querySelector('[name=name]').focus({ preventScroll: true }); }, 600);
  });

  /* ---------- filtr témat (Pro firmy) ---------- */
  var chips = $$('[data-topic-filter]');
  if (chips.length) {
    var cards = $$('[data-group]');
    function setFilter(f) {
      chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c.dataset.topicFilter === f)); });
      cards.forEach(function (c) { var g = c.dataset.group; c.hidden = !(f === 'all' || g === 'all' || g === f); });
    }
    chips.forEach(function (c) { c.addEventListener('click', function () { setFilter(c.dataset.topicFilter); track('topic_filter', { filter: c.dataset.topicFilter }); }); });
    setFilter('all');
  }

  /* ---------- obsah stránky: zvýraznění aktuální sekce ---------- */
  var tocLinks = $$('.se-toc-link');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var byId = {};
    tocLinks.forEach(function (l) { byId[l.getAttribute('href').slice(1)] = l; });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        tocLinks.forEach(function (l) { l.classList.remove('is-active'); });
        var l = byId[en.target.id];
        if (l) { l.classList.add('is-active'); l.scrollIntoView({ block: 'nearest', inline: 'nearest' }); }
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    Object.keys(byId).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
  }

  /* ---------- mobilní lišta Zavolat / Napsat ---------- */
  var mbar = $('.se-mbar'), kontakt = $('#kontakt'), kontaktVisible = false;
  if (mbar) {
    document.body.classList.add('has-mbar');
    if (kontakt && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { kontaktVisible = en[0].isIntersecting; updBar(); }).observe(kontakt);
    }
    function updBar() {
      var cookieOpen = banner && !banner.hidden;
      mbar.classList.toggle('is-visible', window.scrollY > 500 && !kontaktVisible && !cookieOpen);
    }
    window.addEventListener('scroll', updBar, { passive: true });
    document.addEventListener('click', function () { setTimeout(updBar, 50); });
    updBar();
  }

  /* ---------- zobrazení prvků při scrollu ---------- */
  var rv = $$('.se-rv');
  if (rv.length) {
    if ('IntersectionObserver' in window) {
      var rio = new IntersectionObserver(function (en) {
        en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); rio.unobserve(x.target); } });
      }, { rootMargin: '0px 0px -8% 0px' });
      rv.forEach(function (el) { rio.observe(el); });
    } else rv.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- skok na konkrétní referenci: zvýraznit kartu ---------- */
  if (location.hash.indexOf('#ref-') === 0) {
    var card = document.getElementById(location.hash.slice(1));
    if (card) card.classList.add('se-ref-hit');
  }
})();
