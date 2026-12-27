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

document.addEventListener('DOMContentLoaded', () => {
  const video = document.querySelector('#converse .converse__video');
  if (!video) return;

  video.muted = true; // autoplay ke liye muted zaroori hai
  const play = () => video.play().catch(err => console.log('Autoplay error:', err));

  play();
  // agar browser block kare, to pehle click/touch par chalega
  document.addEventListener('click', play, { once: true });
  document.addEventListener('touchstart', play, { once: true });
});
(function () {
    var btn = document.querySelector('.ssr-btn');
    var more = document.getElementById('ssrMore');
    btn.addEventListener('click', function () {
        more.hidden = !more.hidden;
        btn.textContent = more.hidden ? 'Read More' : 'Read Less';
        btn.setAttribute('aria-expanded', String(!more.hidden));
    });
})();
window.initShrReviews = async function () {
  var root = document.getElementById('shr_wrapper');
  var track = document.getElementById('shr_track');
  var LIMIT = 90;

  function el(tag, cls, text) {
    var node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text) node.textContent = text;
    return node;
  }
  function stars(n) {
    var full = Math.round(n);
    return '★'.repeat(full) + '☆'.repeat(5 - full);
  }

  function makeCard(r) {
    var who = r.authorAttribution || {};
    var card = el('div', 'shr_card');
    var user = el('div', 'shr_user');
    var left = el('a', 'shr_user_left');
    left.href = who.uri || '#';
    left.target = '_blank';
    left.rel = 'noopener';
    if (who.photoURI) {
      var photo = el('img', 'shr_avatar');
      photo.src = who.photoURI;
      photo.alt = '';
      photo.referrerPolicy = 'no-referrer';
      left.appendChild(photo);
    }
    left.appendChild(el('span', 'shr_name', who.displayName));

    var icon = el('img', 'shr_g_icon');
    icon.src = 'https://cdn-icons-png.flaticon.com/512/300/300221.png';
    icon.alt = 'Google';
    user.append(left, icon);

    var full = r.text || '';
    var long = full.length > LIMIT;
    var short = long ? full.slice(0, LIMIT) + '...' : full;
    var p = el('p', 'shr_review_text');
    var body = el('span', '', short);
    p.appendChild(body);

    if (long) {
      var more = el('button', 'shr_read_more', 'Read more');
      more.type = 'button';
      more.addEventListener('click', function () {
        var open = more.textContent === 'Read more';
        body.textContent = open ? full : short;
        more.textContent = open ? 'Read less' : 'Read more';
      });
      p.append(el('br'), more);
    }

    card.append(user, el('div', 'shr_stars', stars(r.rating)), p,
      el('small', 'shr_time', r.relativePublishTimeDescription));
    return card;
  }

  try {
    const { Place } = await google.maps.importLibrary('places');
    const place = new Place({ id: 'ChIJP9W6dz3vDDkRUIUD1C-HiBM' });
    await place.fetchFields({ fields: ['rating', 'userRatingCount', 'reviews'] });

    var rating = root.querySelector('.shr_rating');
    rating.append(el('b', '', String(place.rating)), ' ',
      el('span', 'shr_stars', stars(place.rating)), ' (' + place.userRatingCount + ')');

    (place.reviews || []).forEach(function (r) { track.appendChild(makeCard(r)); });
  } catch (error) {
    console.error('Google reviews error:', error);
    track.textContent = 'Reviews abhi load nahi ho paye.';
  }

  function moveSlide(dir) {
    var card = track.querySelector('.shr_card');
    if (!card) return;
    var atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 5;
    if (dir > 0 && atEnd) track.scrollTo({ left: 0, behavior: 'smooth' });
    else track.scrollBy({ left: dir * (card.offsetWidth + 20), behavior: 'smooth' });
  }

  root.querySelectorAll('.shr_btn').forEach(function (b) {
    b.addEventListener('click', function () { moveSlide(Number(b.dataset.dir)); });
  });
  setInterval(function () { if (!root.matches(':hover')) moveSlide(1); }, 5000);
};

<script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&loading=async&callback=initShrReviews"></script>
(function () {
    var root = document.querySelector('.mls');
    var track = root.querySelector('.mls-track');
    root.querySelectorAll('.mls-nav button').forEach(function (b) {
        b.addEventListener('click', function () {
            var step = track.querySelector('.mls-card').offsetWidth + 24;
            track.scrollBy({ left: Number(b.dataset.dir) * step, behavior: 'smooth' });
        });
    });
})();
(function () {
    var root = document.querySelector('.emi');
    var $ = function (id) { return document.getElementById('emi-' + id); };
    var money = function (n) { return '₹ ' + Math.round(n).toLocaleString('en-IN'); };

    function calculate() {
        var p = Number($('amount').value);
        var r = Number($('rate').value) / 1200;
        var n = Math.round(Number($('years').value) * 12);

        if (!(p > 0 && r >= 0 && n > 0)) {
            ['monthly', 'principal', 'interest', 'total'].forEach(function (id) { $(id).textContent = '—'; });
            return;
        }

        var emi = r === 0 ? p / n : p * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
        $('monthly').textContent = money(emi);
        $('principal').textContent = money(p);
        $('interest').textContent = money(emi * n - p);
        $('total').textContent = money(emi * n);
    }

    root.querySelectorAll('input[type=range]').forEach(function (range) {
        var box = document.getElementById(range.dataset.for);
        range.addEventListener('input', function () { box.value = range.value; calculate(); });
        box.addEventListener('input', function () { range.value = box.value; calculate(); });
    });

    calculate();
})();
