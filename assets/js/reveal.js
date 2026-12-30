/* Reveal on scroll - the entrance the Silver Wolf site has (Elementor's
   fadeInUp / fadeInLeft / fadeInRight), done with CSS transitions and one
   IntersectionObserver, no library.

   Authoring:
     data-reveal="up|down|start|end|scale|fade"   one element
     data-reveal-delay="300"                      extra delay in ms
     data-reveal-children="up 110"                tag every child: direction, stagger step
   Inner pages get a conservative set of cards and headings tagged here, so a
   page needs no markup at all to take part.

   The <html> class that hides tagged elements is set by a tiny inline script
   in the head (so nothing flashes visible before this file runs) and only
   when the observer exists and the user has not asked for reduced motion.
   Once an element has come in, every hook is removed again: its own CSS -
   hover lifts included - is back in charge. */
(function () {
  'use strict';
  var root = document.documentElement;
  var armed = root.classList.contains('js-reveal');
  window.__isoReveal = true;                       // tells the head script we are here
  if (!armed) return;                              // reduced motion, or no observer

  var AUTO_SINGLE = [
    '.section-title', '.section-subtitle', '.section-intro',
    '.sol-section-label', '.dsol-label', '.dsol-eyebrow', '.story-label',
    '.sx-band-inner'
  ];
  var AUTO_CARDS = [
    '.dsol-cap-card', '.dsol-buyer-card', '.dsol-stat', '.dsol-step',
    '.sol-card', '.group-nav-card', '.group-stat', '.campus-card', '.stat-card',
    '.pship-model-card', '.ct-info-card', '.ct-stat', '.sx-card', '.sx-step',
    '.how-step', '.cn-step', '.adm-step', '.sol-stat'
  ];

  var prepped = [];
  // Tags an element at runtime. It was painted visible, so the hidden state is applied with
  // transitions off (rv-prep) and committed before transitions return - otherwise the element
  // would fade OUT first. Anything already inside the first viewport is left alone: hiding it
  // now would be a flash of content, which is worse than one block not animating.
  function tag(el, dir) {
    if (el.hasAttribute('data-reveal') || el.hasAttribute('data-split')) return;   // split headings have their own entrance
    if (el.closest('.hero, .hero__card, nav, header, footer')) return;   // the hero has its own motion
    if (el.getBoundingClientRect().top < window.innerHeight + 8) return;
    el.classList.add('rv-prep');
    el.setAttribute('data-reveal', dir);
    prepped.push(el);
  }

  // 1) containers that ask for all their children
  Array.prototype.forEach.call(document.querySelectorAll('[data-reveal-children]'), function (p) {
    var parts = (p.getAttribute('data-reveal-children') || 'up').trim().split(/\s+/);
    var dir = parts[0] || 'up', step = parseInt(parts[1] || '100', 10) || 0, i = 0;
    Array.prototype.forEach.call(p.children, function (c) {
      tag(c, dir);
      if (c.hasAttribute('data-reveal') && !c.hasAttribute('data-reveal-delay')) c.setAttribute('data-reveal-delay', String(i * step));
      i++;
    });
  });

  // 2) inner-page patterns, only where nothing was tagged by hand
  if (!document.body.classList.contains('page-home')) {
    Array.prototype.forEach.call(document.querySelectorAll(AUTO_SINGLE.join(',')), function (el) { tag(el, 'up'); });
    Array.prototype.forEach.call(document.querySelectorAll(AUTO_CARDS.join(',')), function (el) {
      tag(el, 'up');
      if (!el.hasAttribute('data-reveal-delay') && el.parentElement) {
        // stagger by position among tagged siblings, capped so a long list never waits
        var n = 0, s = el;
        while ((s = s.previousElementSibling)) if (s.hasAttribute('data-reveal')) n++;
        el.setAttribute('data-reveal-delay', String(Math.min(n, 5) * 90));
      }
    });
  }

  var els = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
  if (!els.length) { root.classList.remove('js-reveal'); return; }

  // commit the hidden state of the runtime-tagged elements, then let them transition again
  if (prepped.length) {
    void document.body.offsetHeight;
    requestAnimationFrame(function () { prepped.forEach(function (el) { el.classList.remove('rv-prep'); }); });
  }

  els.forEach(function (el) {
    var d = parseInt(el.getAttribute('data-reveal-delay') || '0', 10) || 0;
    if (d) el.style.setProperty('--rv-delay', d + 'ms');
  });

  function finish(el) {
    el.removeAttribute('data-reveal');
    el.removeAttribute('data-reveal-delay');
    el.classList.remove('is-in');
    el.style.removeProperty('--rv-delay');
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target;
      io.unobserve(el);
      var cs = getComputedStyle(el);
      var dur = (parseFloat(cs.transitionDuration) || 1) * 1000;
      var delay = parseFloat(el.style.getPropertyValue('--rv-delay')) || 0;
      el.classList.add('is-in');
      setTimeout(function () { finish(el); }, dur + delay + 120);
    });
  }, { root: null, rootMargin: '0px 0px -10% 0px', threshold: 0.06 });

  els.forEach(function (el) { io.observe(el); });

  // printing, or anything that cannot scroll: show everything
  window.addEventListener('beforeprint', function () { els.forEach(finish); root.classList.remove('js-reveal'); });
})();

/* Autoplaying background films (the home hero, the four solution cards):
   each one rests while it is scrolled out of view, so a phone is not decoding
   five videos at once, and none of them moves for a visitor who has asked
   for reduced motion - they keep the opening frame instead. */
(function () {
  'use strict';
  var films = document.querySelectorAll('video[autoplay][muted]');
  if (!films.length) return;
  var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function play(v) { var p = v.play(); if (p && p.catch) p.catch(function () {}); }

  Array.prototype.forEach.call(films, function (v) {
    if (still) { v.removeAttribute('autoplay'); v.pause(); v.currentTime = 0; }
  });
  if (still || !('IntersectionObserver' in window)) return;

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) play(e.target); else e.target.pause();
    });
  }, { rootMargin: '120px 0px' });
  Array.prototype.forEach.call(films, function (v) { io.observe(v); });
})();
