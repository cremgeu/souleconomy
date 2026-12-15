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
})();
