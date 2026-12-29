/* ============================================================
   MM Motion Engine — award-site grade motion layer (dependency free)
   Inspired by obys.agency / binaery / paisana style interactions:
   preloader counter, inertia scroll, split-text reveals, image
   parallax + velocity skew, magnetic buttons, marquee, custom
   cursor, horizontal pinned galleries, film grain, scroll progress.
   Usage: <link rel="stylesheet" href="enhance.css">
          <script src="enhance.js"></script>   (in <head>, no defer)
          optional: window.MM_OPTIONS = {...}  before the script tag
   ============================================================ */
(function () {
  'use strict';

  var html = document.documentElement;
  var OPT = window.MM_OPTIONS || {};
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var touch = window.matchMedia('(hover: none), (pointer: coarse)').matches;

  function opt(name, fallback) {
    return OPT[name] === undefined ? fallback : OPT[name];
  }
  var enabled = !reduced;
  var useCursor = opt('cursor', true) && !touch;
  var usePreloader = opt('preloader', true);
  var useSmooth = opt('smooth', true) && !touch;
  var useGrain = opt('grain', true);
  var useParallax = opt('parallax', true);
  var useSkew = opt('skew', true);
  var useSplit = opt('split', true);
  var useMagnetic = opt('magnetic', !touch);
  var useProgress = opt('progress', true);

  /* ---------- global image fallback: if a photo fails / is network-
     blocked (e.g. ERR_BLOCKED_BY_ORB on restricted networks), swap it
     for a self-contained gradient tile instead of a browser "blocked"
     placeholder. Keeps demos looking intentional with zero deps. ---------- */
  (function imageErrorFallback() {
    var accent = (OPT.accent && /^[#a-zA-Z0-9]+$/.test(OPT.accent)) ? OPT.accent : '#c9a87c';
    var brand = String(OPT.brand || 'TekTrend').replace(/[^a-zA-Z0-9 &._-]/g, '').slice(0, 22) || 'TekTrend';
    var tile = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
      "<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='800'>" +
      "<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'>" +
      "<stop offset='0' stop-color='" + accent + "'/>" +
      "<stop offset='1' stop-color='#141414'/></linearGradient></defs>" +
      "<rect width='1200' height='800' fill='url(#g)'/>" +
      "<circle cx='870' cy='250' r='210' fill='rgba(255,255,255,0.08)'/>" +
      "<text x='60' y='720' font-family='Georgia,serif' font-size='44' fill='rgba(255,255,255,0.9)'>" + brand + "</text>" +
      "</svg>"
    );
    function swap(img) {
      if (!img || img.getAttribute('data-mm-fb') === '1') return;
      img.setAttribute('data-mm-fb', '1');
      img.src = tile;
    }
    // capture-phase error listener catches <img> load failures
    window.addEventListener('error', function (e) {
      var t = e && e.target;
      if (t && t.tagName === 'IMG') swap(t);
    }, true);
    // sweep images that finished already-failed before listener attached
    function sweep() {
      var imgs = document.images;
      for (var i = 0; i < imgs.length; i++) {
        var im = imgs[i];
        if (im.complete && im.naturalWidth === 0 && im.getAttribute('data-mm-fb') !== '1') {
          if (im.currentSrc && im.currentSrc.indexOf('data:') === 0) continue;
          swap(im);
        }
      }
    }
    if (document.readyState === 'complete') sweep();
    else window.addEventListener('load', sweep);
  })();

  /* ---------- detect light/dark page for overlay colors ---------- */
  function bodyIsDark() {
    try {
      var bg = getComputedStyle(document.body || html).backgroundColor;
      var m = bg.match(/(\d+)\D+(\d+)\D+(\d+)/);
      if (!m) return true;
      var lum = (0.299 * +m[1] + 0.587 * +m[2] + 0.114 * +m[3]) / 255;
      return lum < 0.5;
    } catch (e) { return true; }
  }

  /* ================= Preloader (created before first paint) ========== */
  var pre = null;
  if (usePreloader && enabled) {
    html.classList.add('mm-preloading');
    pre = document.createElement('div');
    pre.className = 'mm-preload';
    var brand = (OPT.brand || document.title.split('·')[0].split('|')[0].trim() || 'MM');
    pre.innerHTML =
      '<div class="mm-preload__bar"><span class="mm-preload__brand"></span>' +
      '<span class="mm-preload__num">0</span></div>' +
      '<div class="mm-preload__pct"><i></i></div>';
    pre.querySelector('.mm-preload__brand').textContent = brand;
    var inject = function () { document.body.appendChild(pre); };
    if (document.body) inject(); else document.addEventListener('DOMContentLoaded', inject);
  }

  /* ================= state ================= */
  var scroll = { current: 0, target: 0, max: 0, velocity: 0, locked: false };
  var rafs = [];
  var parallaxEls = [];
  var splitObserved = [];

  function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }
  function lerp(a, b, t) { return a + (b - a) * t; }

  /* ================= Inertia (Lenis-style window) scroll ============== */
  function initSmoothScroll() {
    if (!useSmooth || !enabled) return;
    // do not fight layouts that scroll internally
    var bOver = getComputedStyle(document.body).overflow;
    if (bOver.indexOf('hidden') === 0 && getComputedStyle(document.body).height === '100vh') return;

    scroll.current = scroll.target = window.scrollY;
    var easing = opt('smoothEase', 0.085);
    var wheelAccum = 0;

    window.addEventListener('wheel', function (e) {
      if (scroll.locked) return;
      e.preventDefault();
      scroll.target = clamp(scroll.target + e.deltaY * (e.deltaMode === 1 ? 33 : 1), 0, scroll.max);
    }, { passive: false });

    // sync when user uses scrollbar, keyboard, anchors or touch
    var syncing = false;
    window.addEventListener('scroll', function () {
      if (syncing) return;
      if (Math.abs(window.scrollY - scroll.current) > 2) {
        scroll.target = scroll.current = window.scrollY;
      }
    }, { passive: true });

    function frame() {
      scroll.max = document.body.scrollHeight - window.innerHeight;
      var prev = scroll.current;
      if (Math.abs(scroll.target - scroll.current) > 0.4) {
        syncing = true;
        scroll.current = lerp(scroll.current, scroll.target, easing);
        window.scrollTo(0, scroll.current);
        syncing = false;
      }
      scroll.velocity = scroll.current - prev;
      rafs.forEach(function (f) { f(); });
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);

    // smooth anchor jumps
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href^="#"]');
      if (!a) return;
      var id = a.getAttribute('href').slice(1);
      if (!id) return;
      var t = document.getElementById(id);
      if (!t) return;
      e.preventDefault();
      scroll.target = clamp(t.getBoundingClientRect().top + scroll.current, 0, scroll.max);
    });
  }
  // fallback ticker when smooth scroll disabled — still need velocity for fx
  function initFallbackTicker() {
    if (useSmooth && enabled) return;
    var prev = window.scrollY;
    function frame() {
      scroll.current = scroll.target = window.scrollY;
      scroll.velocity = window.scrollY - prev;
      prev = window.scrollY;
      rafs.forEach(function (f) { f(); });
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  }

  /* ================= Split-text word reveal =========================== */
  function splitInto(node, host, idx) {
    if (node.nodeType === 3) {
      var toks = node.textContent.match(/\s+|\S+/g) || [];
      toks.forEach(function (tok) {
        if (/^\s+$/.test(tok)) { host.appendChild(document.createTextNode(' ')); return; }
        var outer = document.createElement('span');
        outer.className = 'mm-word';
        var inner = document.createElement('span');
        inner.className = 'mm-word__i';
        inner.textContent = tok;
        inner.style.transitionDelay = (idx.i++ * 0.05) + 's';
        outer.appendChild(inner);
        host.appendChild(outer);
      });
    } else if (node.nodeName === 'BR') {
      host.appendChild(document.createElement('br'));
    } else if (node.nodeType === 1) {
      var cl = node.cloneNode(false); // keep element + attrs/classes, drop its children for re-split
      Array.prototype.slice.call(node.childNodes).forEach(function (c) { splitInto(c, cl, idx); });
      host.appendChild(cl);
    }
  }
  function splitWords(el) {
    if (el.closest('.mm-preload') || el.dataset.mmDone) return;
    el.dataset.mmDone = '1';
    var kids = Array.prototype.slice.call(el.childNodes);
    var frag = document.createDocumentFragment();
    var idx = { i: 0 };
    kids.forEach(function (n) { splitInto(n, frag, idx); });
    el.textContent = '';
    el.appendChild(frag);
    splitObserved.push(el);
  }
  function initSplit() {
    if (!useSplit || !enabled) return;
    var sel = OPT.splitSelector || 'h1, h2[data-mm-split], .mm-split, [data-mm-split]';
    document.querySelectorAll(sel).forEach(splitWords);
    // late-added nodes
    var mo = new MutationObserver(function (ms) {
      ms.forEach(function (m) {
        m.addedNodes.forEach(function (n) {
          if (n.nodeType === 1 && n.matches && n.matches(sel)) splitWords(n);
        });
      });
    });
    mo.observe(document.body, { childList: true, subtree: true });
  }

  /* ================= Intersection reveal ============================== */
  function initReveals() {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        el.classList.add('mm-in');
        if (el.classList.contains('mm-word-host') || el.dataset.mmSplit) {}
        io.unobserve(el);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    // split hosts animate when visible
    splitObserved.forEach(function (el) { io.observe(el); });
    // opt-in reveals
    document.querySelectorAll('[data-mm-reveal]').forEach(function (el) { io.observe(el); });
    // stagger groups
    document.querySelectorAll('[data-mm-stagger]').forEach(function (g) {
      var ioG = new IntersectionObserver(function (es) {
        es.forEach(function (en) {
          if (!en.isIntersecting) return;
          Array.prototype.forEach.call(en.target.children, function (c, i) {
            c.style.transitionDelay = (i * 0.08) + 's';
            c.classList.add('mm-in');
          });
          ioG.unobserve(en.target);
        });
      }, { threshold: 0.1 });
      ioG.observe(g);
    });
    window.__mmIO = io;
  }

  /* ================= Parallax + velocity skew ========================= */
  function initParallax() {
    if ((!useParallax && !useSkew) || !enabled) return;
    var sel = OPT.parallaxSelector || 'img';
    document.querySelectorAll(sel).forEach(function (img) {
      if (img.closest('.mm-preload, [data-mm-slider], [data-mm-carousel], .mm-ba')) return;
      if (img.offsetWidth < 140 && img.clientHeight < 140) return;
      if (img.dataset.mmNoPar) return;
      img.classList.add('mm-par');
      parallaxEls.push({
        el: img,
        speed: parseFloat(img.getAttribute('data-mm-speed') || (img.offsetWidth > 700 ? 0.06 : 0.12)),
        skew: img.hasAttribute('data-mm-skew') || useSkew
      });
    });
  }
  function parallaxFrame() {
    if (!parallaxEls.length) return;
    var vh = window.innerHeight;
    for (var i = 0; i < parallaxEls.length; i++) {
      var p = parallaxEls[i];
      var r = p.el.getBoundingClientRect();
      if (r.bottom < -120 || r.top > vh + 120) continue;
      var center = r.top + r.height / 2 - vh / 2;
      var y = useParallax ? -center * p.speed : 0;
      var sk = useSkew && p.skew ? clamp(scroll.velocity * 0.16, -5, 5) : 0;
      p.el.style.transform = 'translate3d(0,' + y.toFixed(2) + 'px,0)' +
        (sk ? ' skewY(' + sk.toFixed(2) + 'deg)' : '');
    }
  }

  /* ================= Marquee ========================================== */
  function initMarquee() {
    // auto-promote existing ticker strips on the page
    document.querySelectorAll('.marquee, .marquee-track, [data-marquee]').forEach(function (el) {
      if (el.classList.contains('mm-marquee') || el.closest('.mm-marquee')) return;
      var txt = el.textContent.trim();
      if (!txt) return;
      var wrap = document.createElement('div');
      wrap.className = 'mm-marquee';
      wrap.innerHTML = '<div class="mm-marquee__inner"></div>';
      wrap.firstChild.textContent = txt + '  •  ';
      el.classList.add('mm-marquee-host');
      el.style.overflow = 'hidden';
      var s = el.style;
      s.whiteSpace = 'nowrap';
      s.display = 'flex';
      s.position = 'relative';
      el.appendChild(wrap.firstChild);
      var clone = wrap.firstChild.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.className = 'mm-marquee__inner mm-marquee__copy';
      el.appendChild(clone);
    });
    document.querySelectorAll('.mm-marquee').forEach(function (mq) {
      if (mq.dataset.mmDone) return;
      mq.dataset.mmDone = '1';
      var inner = mq.querySelector('.mm-marquee__inner');
      if (!inner) {
        inner = document.createElement('div');
        inner.className = 'mm-marquee__inner';
        while (mq.firstChild) inner.appendChild(mq.firstChild);
        mq.appendChild(inner);
      }
      inner.setAttribute('aria-hidden', 'false');
      var clone = inner.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.className = 'mm-marquee__inner mm-marquee__copy';
      mq.appendChild(clone);
      var dur = (mq.getAttribute('data-mm-duration') || 22) + 's';
      inner.style.animationDuration = dur;
      clone.style.animationDuration = dur;
      if (mq.hasAttribute('data-mm-reverse')) {
        inner.style.animationDirection = 'reverse';
        clone.style.animationDirection = 'reverse';
      }
    });
  }

  /* ================= Magnetic ========================================== */
  function initMagnetic() {
    if (!useMagnetic || !enabled) return;
    var sel = OPT.magneticSelector || '[data-mm-magnetic], .nav-cta, .btn, .cta-btn, button:not(.mm-nomagnetic)';
    document.querySelectorAll(sel).forEach(function (el) {
      if (el.dataset.mmMag) return;
      el.dataset.mmMag = '1';
      var strength = parseFloat(el.getAttribute('data-mm-strength') || 0.32);
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var x = (e.clientX - r.left - r.width / 2) * strength;
        var y = (e.clientY - r.top - r.height / 2) * strength;
        el.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px)';
        el.style.transition = 'transform .18s ease-out';
      });
      el.addEventListener('mouseleave', function () {
        el.style.transition = 'transform .5s cubic-bezier(.23,1,.32,1)';
        el.style.transform = '';
      });
    });
  }

  /* ================= Custom cursor ==================================== */
  function initCursor() {
    if (!useCursor || !enabled) return;
    var dot = document.createElement('div'); dot.className = 'mm-cursor';
    var ring = document.createElement('div'); ring.className = 'mm-cursor-ring';
    document.body.appendChild(dot); document.body.appendChild(ring);
    var mx = innerWidth / 2, my = innerHeight / 2, rx = mx, ry = my;
    window.addEventListener('mousemove', function (e) {
      mx = e.clientX; my = e.clientY;
      dot.style.transform = 'translate(' + mx + 'px,' + my + 'px)';
      var t = e.target.closest('a,button,input,textarea,select,[data-mm-cursor]');
      ring.classList.toggle('is-hover', !!t);
      var label = t && t.getAttribute('data-mm-cursor');
      if (label) { ring.textContent = label; } else if (t) { ring.textContent = ''; ring.classList.add('is-link'); }
      else { ring.textContent = ''; ring.classList.remove('is-link'); }
    });
    (function frame() {
      rx = lerp(rx, mx, 0.16); ry = lerp(ry, my, 0.16);
      ring.style.transform = 'translate(' + rx.toFixed(1) + 'px,' + ry.toFixed(1) + 'px)';
      requestAnimationFrame(frame);
    })();
    html.classList.add('mm-cursor-on');
  }

  /* ================= Horizontal pinned gallery ======================== */
  function initHScroll() {
    document.querySelectorAll('[data-mm-hscroll]').forEach(function (sec) {
      var track = sec.querySelector('.mm-hs__track');
      if (!track) return;
      sec.classList.add('mm-hs');
      function measure() {
        var dist = Math.max(0, track.scrollWidth - window.innerWidth);
        sec.style.height = (dist + window.innerHeight) + 'px';
        track.style.position = 'sticky';
        track.style.top = '0';
      }
      measure();
      window.addEventListener('resize', measure);
      rafs.push(function () {
        var r = sec.getBoundingClientRect();
        var dist = Math.max(0, track.scrollWidth - window.innerWidth);
        var p = clamp(-r.top / (r.height - window.innerHeight || 1), 0, 1);
        track.style.transform = 'translate3d(' + (-p * dist).toFixed(1) + 'px,0,0)';
      });
    });
  }

  /* ================= Count-up numbers ================================== */
  function initCounters() {
    var els = document.querySelectorAll('[data-mm-count]');
    if (!els.length) return;
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        io.unobserve(el);
        var to = parseFloat(el.getAttribute('data-mm-count'));
        var suffix = el.getAttribute('data-mm-suffix') || '';
        var prefix = el.getAttribute('data-mm-prefix') || '';
        var t0 = performance.now(), dur = 1400;
        (function step(t) {
          var p = clamp((t - t0) / dur, 0, 1);
          var e = 1 - Math.pow(1 - p, 3);
          el.textContent = prefix + Math.round(to * e).toLocaleString() + suffix;
          if (p < 1) requestAnimationFrame(step);
        })(t0);
      });
    }, { threshold: 0.4 });
    els.forEach(function (el) { io.observe(el); });
  }

  /* ================= Scroll progress + grain =========================== */
  function initChrome() {
    var dark = null;
    if (useProgress) {
      var bar = document.createElement('div');
      bar.className = 'mm-progress';
      bar.innerHTML = '<i></i>';
      document.body.appendChild(bar);
      var fill = bar.querySelector('i');
      rafs.push(function () {
        var max = document.body.scrollHeight - innerHeight;
        fill.style.transform = 'scaleX(' + (max > 0 ? clamp(scroll.current / max, 0, 1) : 0) + ')';
      });
    }
    if (useGrain) {
      var g = document.createElement('div');
      g.className = 'mm-grain';
      document.body.appendChild(g);
    }
    // nav hide/show on scroll direction (only for fixed bars tagged or common nav selectors)
    var nav = document.querySelector('.navbar, header.mm-autohide, [data-mm-nav]');
    if (nav && getComputedStyle(nav).position === 'fixed') {
      nav.classList.add('mm-nav');
      var last = 0;
      rafs.push(function () {
        var y = scroll.current;
        var down = y > last && y > 220;
        nav.classList.toggle('mm-nav--hidden', down);
        nav.classList.toggle('is-scrolled', y > 40);
        last = y;
      });
    }
  }

  /* ================= Preloader drive =================================== */
  function drivePreloader(done) {
    if (!pre) { done(); return; }
    var finished = false;
    function finish() {
      if (finished) return;
      finished = true;
      clearInterval(iv);
      pre.classList.add('is-done');
      html.classList.remove('mm-preloading');
      html.classList.add('mm-loaded');
      if (!location.hash) window.scrollTo(0, 0); // undo browser scroll-restoration
      setTimeout(function () { if (pre.parentNode) pre.remove(); done(); }, 900);
    }
    var num = pre.querySelector('.mm-preload__num');
    var pct = pre.querySelector('.mm-preload__pct i');
    var t0 = performance.now(), dur = opt('preloadMs', 1200);
    var loaded = document.readyState === 'complete';
    window.addEventListener('load', function () { loaded = true; });
    // interval (not rAF) so hidden tabs still progress
    var iv = setInterval(function () {
      var p = clamp((performance.now() - t0) / dur, 0, 1);
      var v = Math.round(clamp(p * 100 + (loaded ? 8 : 0), 0, 100));
      num.textContent = v;
      pct.style.transform = 'scaleX(' + (v / 100) + ')';
      if (v >= 100) finish();
    }, 50);
    // safety: never trap the page
    setTimeout(finish, 5000);
  }

  /* ================= Image mask reveal ================================ */
  /* Usage: <div data-mm-mask><img src="..."></div>  or  <img data-mm-mask> */
  function initMaskReveal() {
    if (!enabled) return;
    var els = document.querySelectorAll('[data-mm-mask]');
    if (!els.length) return;
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add('mm-in');
        io.unobserve(en.target);
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
    els.forEach(function (el) {
      el.classList.add('mm-mask-init');
      io.observe(el);
    });
  }

  /* ================= Sticky headings ================================== */
  /* Usage: <h2 data-mm-sticky>Title</h2> inside a two-column section      */
  function initStickyHeadings() {
    var els = document.querySelectorAll('[data-mm-sticky]');
    if (!els.length) return;
    var nav = document.querySelector('.navbar, header.mm-autohide, [data-mm-nav]');
    var navH = 0;
    if (nav && getComputedStyle(nav).position === 'fixed') navH = nav.offsetHeight;
    var top = Math.round(navH + 28);
    els.forEach(function (el) {
      el.classList.add('mm-sticky');
      if (!el.style.getPropertyValue('--mm-sticky-top')) el.style.setProperty('--mm-sticky-top', top + 'px');
    });
  }

  /* ================= Hover tilt ======================================= */
  /* Usage: <div data-mm-tilt data-mm-tilt-max="8">card</div>             */
  function initTilt() {
    if (!enabled || touch) return;
    document.querySelectorAll('[data-mm-tilt]').forEach(function (el) {
      if (el.dataset.mmTilt === '1') return;
      el.dataset.mmTilt = '1';
      var max = parseFloat(el.getAttribute('data-mm-tilt-max') || 9);
      if (!(max > 0)) max = 9;
      var rx = 0, ry = 0, raf = 0;
      function paint() {
        raf = 0;
        el.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
      }
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        if (!r.width || !r.height) return;
        var px = (e.clientX - r.left) / r.width;
        var py = (e.clientY - r.top) / r.height;
        ry = (px - 0.5) * max * 2;
        rx = (0.5 - py) * max * 2;
        el.style.setProperty('--mm-tilt-x', (px * 100).toFixed(1) + '%');
        el.style.setProperty('--mm-tilt-y', (py * 100).toFixed(1) + '%');
        el.style.transitionDuration = '.12s';
        el.classList.add('is-tilting');
        if (!raf) raf = requestAnimationFrame(paint);
      });
      el.addEventListener('mouseleave', function () {
        el.classList.remove('is-tilting');
        el.style.transitionDuration = '';
        el.style.transform = '';
        rx = ry = 0;
      });
    });
  }

  /* ================= FAQ accordion ==================================== */
  /* Usage:
     <div data-mm-faq data-mm-single>
       <div class="mm-faq__item is-open">
         <button class="mm-faq__q" type="button">Question</button>
         <div class="mm-faq__a"><div>Answer</div></div>
       </div>
     </div>
     Add data-mm-single (or data-mm-faq="single") to close others on open.  */
  function initFaq() {
    var uid = 0;
    document.querySelectorAll('[data-mm-faq]').forEach(function (root) {
      if (root.dataset.mmFaqDone === '1') return;
      root.dataset.mmFaqDone = '1';
      var single = root.hasAttribute('data-mm-single') || root.getAttribute('data-mm-faq') === 'single';
      var items = Array.prototype.slice.call(root.querySelectorAll('.mm-faq__item'));
      items.forEach(function (item) {
        var q = item.querySelector('.mm-faq__q');
        var a = item.querySelector('.mm-faq__a');
        if (!q || !a) return;
        if (q.tagName === 'BUTTON' && !q.getAttribute('type')) q.setAttribute('type', 'button');
        if (!a.id) a.id = 'mm-faq-a-' + (++uid);
        q.setAttribute('aria-controls', a.id);
        a.setAttribute('role', 'region');
        function setOpen(open) {
          item.classList.toggle('is-open', open);
          q.setAttribute('aria-expanded', open ? 'true' : 'false');
          clearTimeout(a._mmFaqT);
          if (!enabled) {
            a.style.maxHeight = open ? 'none' : '0px';
            return;
          }
          if (open) {
            a.style.maxHeight = a.scrollHeight + 'px';
            a._mmFaqT = setTimeout(function () {
              if (item.classList.contains('is-open')) a.style.maxHeight = 'none';
            }, 600);
          } else {
            if (!a.style.maxHeight || a.style.maxHeight === 'none') {
              a.style.maxHeight = a.scrollHeight + 'px';
              void a.offsetHeight;
            }
            a.style.maxHeight = '0px';
          }
        }
        var startOpen = item.classList.contains('is-open');
        a.style.maxHeight = startOpen ? 'none' : '0px';
        q.setAttribute('aria-expanded', startOpen ? 'true' : 'false');
        q.addEventListener('click', function () {
          var open = !item.classList.contains('is-open');
          if (open && single) {
            items.forEach(function (other) {
              if (other === item) return;
              var oq = other.querySelector('.mm-faq__q');
              var oa = other.querySelector('.mm-faq__a');
              if (!oq || !oa) return;
              oq.setAttribute('aria-expanded', 'false');
              other.classList.remove('is-open');
              oa.style.maxHeight = '0px';
            });
          }
          setOpen(open);
        });
      });
    });
  }

  /* ================= Testimonial slider ============================== */
  /* Usage:
     <div data-mm-slider data-mm-autoplay="5000">
       <div class="mm-slider__viewport">
         <div class="mm-slider__track" data-mm-slider-track>
           <div class="mm-slider__slide">...</div> ...
         </div>
       </div>
       <div class="mm-slider__controls">
         <button type="button" data-mm-slider-prev>Prev</button>
         <div data-mm-slider-dots></div>
         <button type="button" data-mm-slider-next>Next</button>
       </div>
     </div>
     Optional: data-mm-start="0" for the first slide.                        */
  function initSliders() {
    document.querySelectorAll('[data-mm-slider]').forEach(function (root) {
      if (root.dataset.mmSliderDone === '1') return;
      var track = root.querySelector('[data-mm-slider-track]');
      if (!track) return;
      var slides = Array.prototype.slice.call(track.children);
      if (!slides.length) return;
      root.dataset.mmSliderDone = '1';
      var vp = track.parentNode || root;
      var prev = root.querySelector('[data-mm-slider-prev]');
      var next = root.querySelector('[data-mm-slider-next]');
      var dotsBox = root.querySelector('[data-mm-slider-dots]');
      var autoplay = parseInt(root.getAttribute('data-mm-autoplay') || '0', 10);
      var index = parseInt(root.getAttribute('data-mm-start') || '0', 10);
      if (!(index >= 0 && index < slides.length)) index = 0;
      var dots = [];
      var drag = null, moved = false, suppressClick = false;
      var timer = null, hovered = false;
      slides.forEach(function (s, i) {
        s.setAttribute('role', 'group');
        s.setAttribute('aria-roledescription', 'slide');
        s.setAttribute('aria-label', (i + 1) + ' of ' + slides.length);
      });
      if (dotsBox) {
        dotsBox.textContent = '';
        slides.forEach(function (s, i) {
          var b = document.createElement('button');
          b.type = 'button';
          b.className = 'mm-slider__dot';
          b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
          b.addEventListener('click', function () { go(i, true); });
          dotsBox.appendChild(b);
          dots.push(b);
        });
      }
      function paint(px) {
        track.style.transform = 'translate3d(calc(' + (-index * 100) + '% + ' + (px || 0).toFixed(1) + 'px),0,0)';
      }
      function updateDots() {
        dots.forEach(function (d, i) {
          d.classList.toggle('is-active', i === index);
          if (i === index) d.setAttribute('aria-current', 'true');
          else d.removeAttribute('aria-current');
        });
      }
      function stopAuto() {
        if (timer) { clearInterval(timer); timer = null; }
      }
      function startAuto() {
        stopAuto();
        if (!(autoplay > 0) || !enabled || hovered || slides.length < 2) return;
        timer = setInterval(function () {
          if (document.hidden || drag) return;
          go(index + 1, false);
        }, autoplay);
      }
      function pauseAuto() { hovered = true; stopAuto(); }
      function restartAuto() { hovered = false; startAuto(); }
      function go(i, user) {
        index = ((i % slides.length) + slides.length) % slides.length;
        track.style.transition = '';
        paint(0);
        updateDots();
        if (user) restartAuto();
      }
      if (prev) prev.addEventListener('click', function () { go(index - 1, true); });
      if (next) next.addEventListener('click', function () { go(index + 1, true); });
      root.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { go(index - 1, true); e.preventDefault(); }
        else if (e.key === 'ArrowRight') { go(index + 1, true); e.preventDefault(); }
      });
      track.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        drag = { x: e.clientX, dx: 0 };
        moved = false;
        track.style.transition = 'none';
        if (track.setPointerCapture) { try { track.setPointerCapture(e.pointerId); } catch (err) {} }
        pauseAuto();
      });
      track.addEventListener('pointermove', function (e) {
        if (!drag) return;
        drag.dx = e.clientX - drag.x;
        if (Math.abs(drag.dx) > 6) moved = true;
        if (!moved) return;
        var dx = drag.dx;
        if ((index === 0 && dx > 0) || (index === slides.length - 1 && dx < 0)) dx *= 0.35;
        track.classList.add('is-dragging');
        paint(dx);
      });
      function endDrag() {
        if (!drag) return;
        var dx = drag.dx;
        drag = null;
        track.classList.remove('is-dragging');
        var w = vp.clientWidth || 1;
        if (moved) {
          suppressClick = true;
          setTimeout(function () { suppressClick = false; }, 80);
        }
        if (Math.abs(dx) > Math.min(90, w * 0.18)) {
          track.style.transition = '';
          go(index + (dx < 0 ? 1 : -1), true);
        } else {
          track.style.transition = '';
          paint(0);
          restartAuto();
        }
      }
      track.addEventListener('pointerup', endDrag);
      track.addEventListener('pointercancel', endDrag);
      track.addEventListener('click', function (e) {
        if (suppressClick) { e.preventDefault(); e.stopPropagation(); }
      }, true);
      root.addEventListener('mouseenter', pauseAuto);
      root.addEventListener('mouseleave', restartAuto);
      root.addEventListener('focusin', pauseAuto);
      root.addEventListener('focusout', function (e) {
        if (!root.contains(e.relatedTarget)) restartAuto();
      });
      go(index, false);
      startAuto();
    });
  }

  /* ================= Drag carousel ==================================== */
  /* Usage:
     <div data-mm-carousel>
       <div class="mm-carousel__viewport">
         <div class="mm-carousel__track" data-mm-carousel-track>
           <div class="mm-carousel__item">...</div> ...
         </div>
       </div>
       <button type="button" data-mm-carousel-prev>Prev</button>
       <button type="button" data-mm-carousel-next>Next</button>
     </div>
     Tune the gap with --mm-carousel-gap.                                      */
  function initCarousels() {
    document.querySelectorAll('[data-mm-carousel]').forEach(function (root) {
      if (root.dataset.mmCarouselDone === '1') return;
      var track = root.querySelector('[data-mm-carousel-track]');
      if (!track) return;
      var items = Array.prototype.slice.call(track.children);
      if (!items.length) return;
      root.dataset.mmCarouselDone = '1';
      var vp = track.parentNode || root;
      var prev = root.querySelector('[data-mm-carousel-prev]');
      var next = root.querySelector('[data-mm-carousel-next]');
      var snaps = [], snapIdx = 0, cur = 0, max = 0;
      var drag = null, moved = false, suppressClick = false;
      function nearest(v) {
        var best = 0, bd = Infinity;
        snaps.forEach(function (s, i) {
          var d = Math.abs(s - v);
          if (d < bd) { bd = d; best = i; }
        });
        return best;
      }
      function apply(px) {
        cur = px;
        track.style.transform = 'translate3d(' + (-px).toFixed(1) + 'px,0,0)';
      }
      function setArrows() {
        if (prev) {
          var pOff = snapIdx <= 0;
          prev.disabled = pOff;
          prev.setAttribute('aria-disabled', pOff ? 'true' : 'false');
        }
        if (next) {
          var nOff = snapIdx >= snaps.length - 1;
          next.disabled = nOff;
          next.setAttribute('aria-disabled', nOff ? 'true' : 'false');
        }
      }
      function goTo(i) {
        if (!snaps.length) return;
        snapIdx = Math.max(0, Math.min(snaps.length - 1, i));
        track.style.transition = '';
        apply(snaps[snapIdx]);
        setArrows();
      }
      function measure() {
        max = Math.max(0, track.scrollWidth - vp.clientWidth);
        snaps = items.map(function (it) { return Math.min(max, Math.max(0, it.offsetLeft)); });
        snaps = snaps.filter(function (v, i, a) { return i === 0 || v !== a[i - 1]; });
        if (snaps.indexOf(max) === -1) snaps.push(max);
        snaps.sort(function (a, b) { return a - b; });
        goTo(Math.min(snapIdx, snaps.length - 1));
      }
      if (prev) prev.addEventListener('click', function () { goTo(snapIdx - 1); });
      if (next) next.addEventListener('click', function () { goTo(snapIdx + 1); });
      track.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        drag = { x: e.clientX, start: cur, dx: 0 };
        moved = false;
        if (track.setPointerCapture) { try { track.setPointerCapture(e.pointerId); } catch (err) {} }
      });
      track.addEventListener('pointermove', function (e) {
        if (!drag) return;
        drag.dx = e.clientX - drag.x;
        if (Math.abs(drag.dx) > 6) moved = true;
        if (!moved) return;
        var v = drag.start - drag.dx;
        if (v < 0) v *= 0.35;
        else if (v > max) v = max + (v - max) * 0.35;
        track.classList.add('is-dragging');
        apply(v);
      });
      function endDrag() {
        if (!drag) return;
        drag = null;
        track.classList.remove('is-dragging');
        if (moved) {
          suppressClick = true;
          setTimeout(function () { suppressClick = false; }, 80);
          goTo(nearest(cur));
        }
      }
      track.addEventListener('pointerup', endDrag);
      track.addEventListener('pointercancel', endDrag);
      track.addEventListener('click', function (e) {
        if (suppressClick) { e.preventDefault(); e.stopPropagation(); }
      }, true);
      window.addEventListener('resize', measure);
      window.addEventListener('load', measure);
      measure();
    });
  }

  /* ================= Before / after slider ============================ */
  /* Usage:
     <div data-mm-beforeafter data-mm-start="50">
       <img src="before.jpg" alt="Before">
       <img src="after.jpg" alt="After">
     </div>
     The first two children must be images. Drag, click or use arrow keys.  */
  function initBeforeAfter() {
    document.querySelectorAll('[data-mm-beforeafter]').forEach(function (root) {
      if (root.dataset.mmBaDone === '1') return;
      var before = root.children[0];
      var after = root.children[1];
      if (!before || !after || before.tagName !== 'IMG' || after.tagName !== 'IMG') return;
      root.dataset.mmBaDone = '1';
      root.classList.add('mm-ba');
      before.classList.add('mm-ba__before');
      after.classList.add('mm-ba__after');
      before.setAttribute('data-mm-no-par', '');
      after.setAttribute('data-mm-no-par', '');
      before.setAttribute('draggable', 'false');
      after.setAttribute('draggable', 'false');
      if (!after.hasAttribute('alt')) after.setAttribute('alt', '');
      var handle = document.createElement('div');
      handle.className = 'mm-ba__handle';
      handle.setAttribute('role', 'slider');
      handle.setAttribute('tabindex', '0');
      handle.setAttribute('aria-label', 'Compare before and after');
      handle.setAttribute('aria-valuemin', '0');
      handle.setAttribute('aria-valuemax', '100');
      handle.innerHTML = '<span class="mm-ba__knob" aria-hidden="true"></span>';
      root.appendChild(handle);
      var pos = parseFloat(root.getAttribute('data-mm-start') || '50');
      if (isNaN(pos)) pos = 50;
      var grabbing = false, grabDX = 0;
      function setPos(p) {
        pos = clamp(p, 0, 100);
        root.style.setProperty('--mm-ba', pos.toFixed(1) + '%');
        handle.setAttribute('aria-valuenow', Math.round(pos));
      }
      function percent(e) {
        var r = root.getBoundingClientRect();
        return r.width ? (e.clientX - r.left) / r.width * 100 : pos;
      }
      root.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        grabbing = true;
        if (root.setPointerCapture) { try { root.setPointerCapture(e.pointerId); } catch (err) {} }
        var p = percent(e);
        grabDX = (e.target === handle || handle.contains(e.target)) ? p - pos : 0;
        setPos(p - grabDX);
        e.preventDefault();
      });
      root.addEventListener('pointermove', function (e) {
        if (!grabbing) return;
        setPos(percent(e) - grabDX);
      });
      function stop() { grabbing = false; }
      root.addEventListener('pointerup', stop);
      root.addEventListener('pointercancel', stop);
      handle.addEventListener('keydown', function (e) {
        var step = e.shiftKey ? 10 : 2;
        if (e.key === 'ArrowLeft') { setPos(pos - step); e.preventDefault(); }
        else if (e.key === 'ArrowRight') { setPos(pos + step); e.preventDefault(); }
        else if (e.key === 'Home') { setPos(0); e.preventDefault(); }
        else if (e.key === 'End') { setPos(100); e.preventDefault(); }
      });
      setPos(pos);
    });
  }

  /* ================= Section counter ================================== */
  /* Add data-mm-section-counter to every counted section.                 */
  /* Optional: data-mm-section-name="Services" for a small label.          */
  function initSectionCounter() {
    var secs = Array.prototype.slice.call(document.querySelectorAll('[data-mm-section-counter]'));
    if (!secs.length || document.querySelector('.mm-section-counter')) return;
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    var box = document.createElement('div');
    box.className = 'mm-section-counter';
    box.setAttribute('aria-hidden', 'true');
    box.innerHTML = '<b>' + pad(1) + '</b><span class="mm-section-counter__sep">/</span><span>' + pad(secs.length) + '</span><em></em>';
    document.body.appendChild(box);
    var num = box.querySelector('b');
    var label = box.querySelector('em');
    var last = -1;
    rafs.push(function () {
      var y = window.pageYOffset || 0;
      var mid = y + (window.innerHeight || 0) * 0.45;
      var idx = 0;
      for (var i = 0; i < secs.length; i++) {
        if (secs[i].getBoundingClientRect().top + y <= mid) idx = i;
      }
      if (idx === last) return;
      last = idx;
      num.textContent = pad(idx + 1);
      label.textContent = secs[idx].getAttribute('data-mm-section-name') || '';
    });
  }

  /* ================= boot ============================================== */
  function boot() {
    if (OPT.accent) html.style.setProperty('--mm-accent', OPT.accent);
    if (bodyIsDark()) html.classList.add('mm-dark'); else html.classList.add('mm-light');
    initSmoothScroll();
    initFallbackTicker();
    initSplit();
    initReveals();
    initMaskReveal();
    initStickyHeadings();
    initFaq();
    initSliders();
    initCarousels();
    initBeforeAfter();
    initSectionCounter();
    initTilt();
    initMarquee();
    initParallax();
    initMagnetic();
    initCursor();
    initHScroll();
    initCounters();
    initChrome();
    html.classList.add('mm-ready');
    // re-measure parallax targets after images load
    window.addEventListener('load', function () {
      parallaxEls = [];
      initParallax();
      initMagnetic();
      initMarquee();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      drivePreloader(function () { boot(); });
    });
    // if no preloader, boot immediately on ready
    if (!pre) document.addEventListener('DOMContentLoaded', boot);
  } else {
    drivePreloader(function () { boot(); });
    if (!pre) boot();
  }
})();
