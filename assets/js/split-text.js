/* Split text - a heading arrives letter by letter, the way the headings on
   itsecurityct.com do (an "animated split text" widget): each character is
   wrapped in its own span and, when the heading scrolls into view, puffs in
   from blurred-and-large with a short delay per character.

   Latin text is split by character. Arabic is split by WORD: its letters
   join, and a letter in its own box would lose its joined form. The heading
   keeps its text for assistive technology through aria-label, and the
   runtime-tagged headings on inner pages are left alone when they are
   already on screen, so nothing visible is ever hidden after first paint.
   The hiding itself rides on the html.js-reveal class the head script sets
   (observer present, no reduced-motion request) - same gate as reveal.js. */
(function () {
  'use strict';
  var root = document.documentElement;
  window.__isoSplit = true;
  if (!root.classList.contains('js-reveal')) return;

  var ARABIC = /[\u0600-\u06FF]/;

  if (!document.body.classList.contains('page-home')) {
    var auto = 'main h1, .dsol-hero h1, .page-hero h1, .page-hero-dark h1, .products-hero h1, h2.section-title';
    Array.prototype.forEach.call(document.querySelectorAll(auto), function (el) {
      if (el.hasAttribute('data-split') || el.closest('nav, header, footer')) return;
      if (el.getBoundingClientRect().top < window.innerHeight + 8) return;
      el.setAttribute('data-split', '');
    });
  }

  var els = Array.prototype.slice.call(document.querySelectorAll('[data-split]'));
  if (!els.length) return;

  function split(el) {
    /* the accessible name: the text with a space wherever a <br> breaks it,
       so "campus<br>where" does not read as one word */
    var probe = el.cloneNode(true);
    Array.prototype.forEach.call(probe.querySelectorAll('br'), function (br) { br.replaceWith(' '); });
    var text = probe.textContent.replace(/\s+/g, ' ').trim();
    var byWord = ARABIC.test(text);
    var index = 0;
    function piece(cls, content) {
      var s = document.createElement('span');
      s.className = cls;
      s.style.setProperty('--char-index', index++);
      s.textContent = content;
      return s;
    }
    /* Every word and letter becomes an inline-block, and the bidi algorithm
       treats an inline-block as a neutral character: on an Arabic page the
       boxes are laid out right to left, so "ISO CITY" read "YTIC OSI" and
       "لماذا ISO City" read "City ISO". On a right-to-left heading each run of
       Latin words (with the spaces inside it) therefore goes into one
       left-to-right isolate, which keeps its own order and is placed as a
       single unit among the Arabic words. */
    var rtl = getComputedStyle(el).direction === 'rtl';
    var LATIN = /[A-Za-z]/;
    function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          var run = null;        // the open left-to-right isolate, if any
          var gap = false;       // a space waiting to learn which side it belongs to
          n.nodeValue.split(/(\s+)/).forEach(function (w) {
            if (!w) return;
            if (/^\s+$/.test(w)) { gap = true; return; }
            var word = document.createElement('span');
            word.className = 'split-word';
            word.setAttribute('aria-hidden', 'true');
            if (byWord) word.appendChild(piece('char', w));
            else Array.from(w).forEach(function (ch) { word.appendChild(piece('char', ch)); });
            if (rtl && LATIN.test(w)) {
              if (run) {
                if (gap) run.appendChild(document.createTextNode(' '));
              } else {
                if (gap) frag.appendChild(document.createTextNode(' '));
                run = document.createElement('span');
                run.className = 'split-ltr';
                run.setAttribute('dir', 'ltr');
                frag.appendChild(run);
              }
              run.appendChild(word);
            } else {
              run = null;
              if (gap) frag.appendChild(document.createTextNode(' '));
              frag.appendChild(word);
            }
            gap = false;
          });
          if (gap) frag.appendChild(document.createTextNode(' '));
          node.replaceChild(frag, n);
        } else if (n.nodeType === 1 && n.tagName !== 'BR') {
          /* gradient text (background-clip: text with a transparent fill, like
             the <em> in "Request a <em>Consultation</em>") paints only its own
             text: cut into letter boxes, every letter would come out invisible.
             Such an element arrives whole, as one piece. */
          var cs = getComputedStyle(n);
          if ((cs.webkitBackgroundClip || cs.backgroundClip) === 'text') {
            n.classList.add('char');
            n.setAttribute('aria-hidden', 'true');
            n.style.setProperty('--char-index', index++);
          } else {
            walk(n);
          }
        }
      });
    }
    el.setAttribute('aria-label', text);
    walk(el);
    /* the whole line lands within ~1.3s however long it is */
    el.style.setProperty('--char-delay', Math.min(30, Math.round(900 / Math.max(index, 1))) + 'ms');
    el.classList.add('is-split');
  }

  els.forEach(split);

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      io.unobserve(e.target);
      e.target.classList.add('is-animated');
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.2 });
  els.forEach(function (el) { io.observe(el); });

  window.addEventListener('beforeprint', function () { els.forEach(function (el) { el.classList.add('is-animated'); }); });
})();
