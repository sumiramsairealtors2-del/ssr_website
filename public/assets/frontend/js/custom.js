(function () {
    'use strict';

    function init() {
        var root = document.querySelector('[data-dest-mosaic="true"]');
        if (!root) return;

        var track  = root.querySelector('.dest-mosaic__track');
        var pin    = root.querySelector('.dest-mosaic__pin');
        var scene  = root.querySelector('.dest-mosaic__scene');
        var figure = root.querySelector('.dest-mosaic__video');
        var video  = root.querySelector('.dest-mosaic__video-element');
        var slot   = root.querySelector('.dest-mosaic__slot');
        var tiles  = root.querySelectorAll('.dest-mosaic__tile');
        var left   = root.querySelectorAll('.dest-mosaic__tile--a, .dest-mosaic__tile--b');
        var right  = root.querySelectorAll('.dest-mosaic__tile--c, .dest-mosaic__tile--d');

        var desktop = window.matchMedia('(min-width: 992px)');
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

        var start = { x: 0, y: 0, w: 0, h: 0 };
        var end   = { x: 0, y: 0, w: 0, h: 0 };
        var ticking = false;
        var active = false;

        function clamp(v, a, b) { return Math.min(Math.max(v, a), b); }
        function lerp(a, b, t) { return a + (b - a) * t; }
        function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

        /* sticky breaks if an ancestor has overflow other than visible/clip */
        function canPin() {
            var el = pin.parentElement;
            while (el && el !== document.body && el !== document.documentElement) {
                var cs = getComputedStyle(el);
                var bad = function (v) { return v !== 'visible' && v !== 'clip'; };
                if (bad(cs.overflowX) || bad(cs.overflowY)) return false;
                el = el.parentElement;
            }
            return true;
        }

        function resetInline() {
            figure.style.cssText = '';
            tiles.forEach(function (t) {
                t.style.opacity = '';
                t.style.transform = '';
            });
        }

        function measure() {
            resetInline();
            var s = scene.getBoundingClientRect();
            var p = pin.getBoundingClientRect();
            var r = slot.getBoundingClientRect();
            start = { x: p.left - s.left, y: p.top - s.top, w: p.width, h: p.height };
            end   = { x: r.left - s.left, y: r.top - s.top, w: r.width, h: r.height };
        }

        function getProgress() {
            var total = track.offsetHeight - window.innerHeight;
            if (total <= 0) return 1;
            return clamp(-track.getBoundingClientRect().top / total, 0, 1);
        }

        function render() {
            ticking = false;
            if (!active) return;

            var p = reduced.matches ? 1 : getProgress();
            var vp = easeOut(clamp(p / 0.6, 0, 1));
            var tp = easeOut(clamp((p - 0.35) / 0.5, 0, 1));

            figure.style.right  = 'auto';
            figure.style.bottom = 'auto';
            figure.style.left   = lerp(start.x, end.x, vp) + 'px';
            figure.style.top    = lerp(start.y, end.y, vp) + 'px';
            figure.style.width  = lerp(start.w, end.w, vp) + 'px';
            figure.style.height = lerp(start.h, end.h, vp) + 'px';

            var shift = (1 - tp) * 90;
            left.forEach(function (t) {
                t.style.opacity = tp;
                t.style.transform = 'translate3d(' + (-shift) + 'px,0,0)';
            });
            right.forEach(function (t) {
                t.style.opacity = tp;
                t.style.transform = 'translate3d(' + shift + 'px,0,0)';
            });
        }

        function requestRender() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(render);
            }
        }

        /* enable animation only when it can really work, otherwise
           CSS fallback shows the final layout (matches reference) */
        function setup() {
            var shouldRun = desktop.matches && canPin();

            if (shouldRun) {
                root.classList.add('is-ready');
                active = true;
                measure();
                render();
            } else {
                root.classList.remove('is-ready');
                active = false;
                resetInline();
            }
        }

        function ensurePlay() {
            if (!video) return;
            video.muted = true;
            var promise = video.play();
            if (promise && promise.catch) {
                promise.catch(function () {
                    var retry = function () { video.play(); };
                    window.addEventListener('touchstart', retry, { once: true });
                    window.addEventListener('click', retry, { once: true });
                    window.addEventListener('scroll', retry, { once: true });
                });
            }
        }

        window.addEventListener('scroll', requestRender, { passive: true });
        window.addEventListener('resize', setup);
        window.addEventListener('load', setup);

        setup();
        ensurePlay();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
(function () {
    'use strict';

    function init() {
        var root = document.querySelector('[data-legacy="true"]');
        if (!root) return;

        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var hasIO = 'IntersectionObserver' in window;

        /* ---------------------------------------------------------
           1. Split heading into words and characters
        --------------------------------------------------------- */
        var heading = root.querySelector('[data-choreo="true"]');
        if (heading && !heading.hasAttribute('data-choreo-ready')) {
            var text = heading.textContent.trim();
            heading.setAttribute('aria-label', text);
            heading.textContent = '';

            var index = 0;
            text.split(/\s+/).forEach(function (word, w, arr) {
                var wordEl = document.createElement('span');
                wordEl.className = 'choreo-word';
                wordEl.setAttribute('aria-hidden', 'true');

                word.split('').forEach(function (ch) {
                    var c = document.createElement('span');
                    c.className = 'choreo-char';
                    c.style.setProperty('--i', index++);
                    c.textContent = ch;
                    wordEl.appendChild(c);
                });

                heading.appendChild(wordEl);
                if (w < arr.length - 1) heading.appendChild(document.createTextNode(' '));
                index++; // small gap between words
            });

            heading.setAttribute('data-choreo-ready', '1');
        }

        /* ---------------------------------------------------------
           2. Counters
        --------------------------------------------------------- */
        var DURATION = 1800;

        function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

        function fmt(value, decimals, group) {
            if (group) {
                return value.toLocaleString('en-US', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            }
            return value.toFixed(decimals);
        }

        var counters = Array.prototype.map.call(
            root.querySelectorAll('.legacy-vision__num[data-count]'),
            function (el) {
                var cfg = {
                    el: el,
                    live: el.querySelector('.legacy-vision__num-live'),
                    ghost: el.querySelector('.legacy-vision__num-ghost'),
                    target: parseFloat(el.getAttribute('data-count')) || 0,
                    decimals: parseInt(el.getAttribute('data-decimals') || '0', 10),
                    group: el.getAttribute('data-group') === '1',
                    prefix: el.getAttribute('data-prefix') || '',
                    suffix: el.getAttribute('data-suffix') || '',
                    done: false
                };
                cfg.text = function (v) {
                    return cfg.prefix + fmt(v, cfg.decimals, cfg.group) + cfg.suffix;
                };
                // ghost always holds the final text so the width never jumps
                if (cfg.ghost) cfg.ghost.textContent = cfg.text(cfg.target);
                if (cfg.live) cfg.live.textContent = cfg.text(cfg.target);
                return cfg;
            }
        );

        function runCounter(cfg) {
            if (cfg.done || !cfg.live) return;
            cfg.done = true;

            if (reduced) {
                cfg.live.textContent = cfg.text(cfg.target);
                return;
            }

            var startTime = null;
            function frame(now) {
                if (startTime === null) startTime = now;
                var t = Math.min((now - startTime) / DURATION, 1);
                cfg.live.textContent = cfg.text(cfg.target * easeOutCubic(t));
                if (t < 1) {
                    requestAnimationFrame(frame);
                } else {
                    cfg.live.textContent = cfg.text(cfg.target);
                }
            }
            cfg.live.textContent = cfg.text(0);
            requestAnimationFrame(frame);
        }

        /* ---------------------------------------------------------
           3. Trigger animations when the section is visible
        --------------------------------------------------------- */
        if (!hasIO) {
            counters.forEach(runCounter);
            return; // CSS fallback keeps everything visible
        }

        root.classList.add('is-armed');

        var sectionIO = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                root.classList.add('is-in');
                sectionIO.disconnect();
            });
        }, { threshold: 0.25 });
        sectionIO.observe(root);

        var counterIO = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var cfg = counters.filter(function (c) { return c.el === entry.target; })[0];
                if (cfg) runCounter(cfg);
                counterIO.unobserve(entry.target);
            });
        }, { threshold: 0.6 });

        counters.forEach(function (cfg) {
            // start from 0 only now that the observer is ready
            if (cfg.live && !reduced) cfg.live.textContent = cfg.text(0);
            counterIO.observe(cfg.el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
(function () {
    'use strict';

    function init() {
        var root = document.querySelector('[data-wcu="true"]');
        if (!root) return;

        var items = root.querySelectorAll('[data-wcu-rise]');
        if (!items.length) return;

        function showAll() {
            items.forEach(function (el) { el.classList.add('is-visible'); });
        }

        // No IntersectionObserver: leave everything visible
        if (!('IntersectionObserver' in window)) {
            showAll();
            return;
        }

        root.classList.add('is-armed');

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            });
        }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });

        items.forEach(function (el) { io.observe(el); });

        // Fail-safe: reveal everything after 2.5s no matter what
        setTimeout(showAll, 2500);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
(function () {
  var section = document.getElementById('converse');
  if (!section) return;

  /* 1. Split heading into animated letters (replaces the hard-coded spans) */
  var heading = section.querySelector('.converse__heading');
  var text = heading.getAttribute('aria-label');
  heading.textContent = '';
  var i = 0;
  text.split(' ').forEach(function (word, w, words) {
    var wordEl = document.createElement('span');
    wordEl.className = 'choreo-word';
    wordEl.setAttribute('aria-hidden', 'true');
    word.split('').forEach(function (ch) {
      var c = document.createElement('span');
      c.className = 'choreo-char';
      c.style.setProperty('--i', i++);
      c.textContent = ch;
      wordEl.appendChild(c);
    });
    heading.appendChild(wordEl);
    if (w < words.length - 1) heading.appendChild(document.createTextNode(' '));
  });

  /* 2. Lazy-load background images */
  var slides = section.querySelectorAll('.converse__slide');
  slides.forEach(function (s) {
    s.style.backgroundImage = "url('" + s.dataset.bg + "')";
  });

  /* 3. Crossfade slides */
  var current = 0;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (slides.length > 1 && !reduce) {
    setInterval(function () {
      slides[current].classList.remove('converse__slide--ais-active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('converse__slide--ais-active');
    }, 5000);
  }

  /* 4. Video: load and play only when section is on screen */
  var video = section.querySelector('.converse__video');
  var videoLoaded = false;
  function loadVideo() {
    if (videoLoaded) return;
    videoLoaded = true;
    video.poster = video.dataset.poster;
    video.src = video.dataset.videoSrc;
    video.addEventListener('canplay', function () {
      video.classList.add('is-playing');
      video.play().catch(function () {});
    }, { once: true });
    video.load();
  }

  /* 5. Reveal text on scroll + trigger video loading */
  var revealEls = section.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          if (!reduce) loadVideo();
        }
      });
    }, { threshold: 0.2 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    loadVideo();
  }
})();