<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sumiram Sai Realtors')</title>

    <title>@yield('title', config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', '')">

    <meta name="keywords" content="@yield('meta_keywords', '')">

    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    @stack('seo_schema')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/brand-entrance.css') }}">
    {{-- Playback modes: tab-session, every-load, homepage-only, once-per-visitor --}}
    <script data-playback="every-load" data-homepage="{{ request()->routeIs('home') ? 'true' : 'false' }}">
        (() => {
            const root = document.documentElement;
            const { playback, homepage } = document.currentScript.dataset;
            const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const navigation = performance.getEntriesByType('navigation')[0];

            if (!Element.prototype.animate || !window.Animation || !('finished' in Animation.prototype) ||
                !HTMLImageElement.prototype.decode ||
                motion.matches || document.hidden || location.hash ||
                navigation?.type === 'back_forward' ||
                (playback === 'homepage-only' && homepage !== 'true')) return;

            const key = 'ssr-brand-entrance';
            let storage;
            try {
                if (playback === 'tab-session') storage = sessionStorage;
                if (playback === 'once-per-visitor') storage = localStorage;
                if (storage?.getItem(key)) return;
            } catch {
                return;
            }

            const controller = new AbortController();
            const stop = () => {
                clearTimeout(timeout);
                window.removeEventListener('pagehide', stop);
                delete root.dataset.brandEntrance;
                delete window.ssrBrandEntrance;
                controller.abort();
            };
            const timeout = setTimeout(stop, 4000);
            window.addEventListener('pagehide', stop);
            window.ssrBrandEntrance = { controller, motion, stop, storage, key };
            root.dataset.brandEntrance = 'pending';
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="preconnect" href="" crossorigin="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/17ykdjjmigezo.css') }}" data-precedence="next">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0bw3ru_hvldn-.css') }}" data-precedence="next">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0ler8fxc5f4u9.css') }}" data-precedence="next">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0h72rwvgein3y.css') }}" data-precedence="next">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/styles.min.css') }}" data-precedence="discover-v3"
        media="">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/search.min.css') }}" data-precedence="discover-v3"
        media="">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/page.min.css') }}" data-precedence="discover-v3"
        media="">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/v3-port.min.css') }}" data-precedence="discover-v3"
        media="">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/motion.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/motion2524.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/v3-port.minfb74.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/page.minfb24.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/search.min02aa.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/styles.mine942.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/3cfpzsg-2b25q.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/1-cssxmawt0rj.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/2daybloxsun_s.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/1lqimzg2az-g8.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0v-htqg3hd-1y.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0bw3ru_hvldn-.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/light.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/21ut6e5ceho0n.css') }}">
    <style data-precedence="discover-v3-lab" data-href="discover-v3-lab-intro discover-v3-intro-timing">
        @media (width: 412px) and (resolution: 1.75dppx) {

            .hero-logo,
            .hero-logo__word,
            .hero-logo__word.is-flying,
            .hero-logo__word.is-flying .hero-logo__letter,
            .hero-logo__letter,
            .hero-logo__rule,
            .hero-logo__sub,
            .search-cue,
            .banner-search--hero,
            .mobile-dock__search-label {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
        }

        [data-lab-agent="1"] .hero-logo,
        [data-lab-agent="1"] .hero-logo__word,
        [data-lab-agent="1"] .hero-logo__word.is-flying,
        [data-lab-agent="1"] .hero-logo__word.is-flying .hero-logo__letter,
        [data-lab-agent="1"] .hero-logo__letter,
        [data-lab-agent="1"] .hero-logo__rule,
        [data-lab-agent="1"] .hero-logo__sub,
        [data-lab-agent="1"] .search-cue,
        [data-lab-agent="1"] .banner-search--hero,
        [data-lab-agent="1"] .mobile-dock__search-label {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
            transition: none !important;
        }

        .hero-logo .hero-logo__letter,
        .hero-logo .hero-logo__sub,
        .hero-logo .hero-logo__rule {
            opacity: 0.01
        }

        @keyframes logo-letter-in {
            0% {
                opacity: 0.01;
                transform: translateY(14px)
            }

            12% {
                opacity: 1
            }

            100% {
                opacity: 1;
                transform: translate(0)
            }
        }

        @keyframes logo-sub-in {
            0% {
                opacity: 0.01;
                transform: translateY(12px)
            }

            12% {
                opacity: 1
            }

            100% {
                opacity: 1;
                transform: translate(0)
            }
        }

        @keyframes logo-rule-in {
            0% {
                opacity: 0.01;
                width: 0
            }

            12% {
                opacity: 1
            }

            100% {
                opacity: 1;
                width: 4.5rem
            }
        }
    </style>
    <link rel="preload" as="script" fetchpriority="low"
        href="{{ asset('assets/frontend/js/17jgc65no27l2.js.download') }}">
    <script async="" src="{{ asset('assets/frontend/js/clarity.js.download') }}"></script>
    <script async="" src="{{ asset('assets/frontend/js/97208821.js.download') }}"></script>
    <script async="" src="{{ asset('assets/frontend/js/events.js.download') }}"></script>
    <script async="" src="{{ asset('assets/frontend/js/dtm.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/949493802200382') }}" async=""></script>
    <script async="" src="{{ asset('assets/frontend/js/fbevents.js.download') }}"></script>
    <script async="" src="{{ asset('assets/frontend/js/DhPixel.js.download') }}"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/bat.js.download') }}"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/insight.min.js.download') }}"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/uwt.js.download') }}"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/js') }}"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/js(1)') }}"></script>
    <script src="{{ asset('assets/frontend/js/2nsn2slz5emql.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/35i5yputl1187.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/41od6_bwwcn4_.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/turbopack-2c3mg3r-05n1w.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/0eu61do8hknyu.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/0v98q06vbr6xl.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/36gb6-xubpn4g.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/1m-djv-owcabi.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/1nhm157-ns9f8.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/2btlqx3g5s277.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/0u89i18vs7khx.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/40nlgwk_38-nm.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/0e8_i0y56g40k.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/1iei_y50gonif.js.download') }}" async=""></script>
    <script src="{{ asset('assets/frontend/js/manifest.json') }}" async=""></script>
    <meta name="theme-color" content="#0b0b0b">
    <meta name="next-size-adjust" content="">
    <meta name="yandex-verification" content="691f8daa8d66c6db">
    <title>Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand.</title>
    <meta name="description"
        content="Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand. Find verified Commercial, Residential & Plots. Call +91 7293 100 100">
    <link rel="manifest" href="http://127.0.0.1:8000/manifest.json">
    <meta name="robots" content="index, follow, max-video-preview:-1, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="http://127.0.0.1:8000/">
    <link rel="alternate" hreflang="en" href="http://127.0.0.1:8000/">
    <link rel="alternate" hreflang="ar" href="http://127.0.0.1:8000/">
    <link rel="alternate" hreflang="ru" href="http://127.0.0.1:8000/">
    <link rel="alternate" hreflang="x-default" href="http://127.0.0.1:8000/">
    <meta property="og:title"
        content="Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand.">
    <meta property="og:description"
        content="Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand. Find verified Commercial, Residential & Plots. Call +91 7293 100 100">
    <meta property="og:url" content="http://127.0.0.1:8000/">
    <meta property="og:image" content="{{ asset('assets/frontend/images/home_hero_landscape_3b3a13b054_prod.jpg') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
        content="Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand.">
    <meta name="twitter:description"
        content="Sumiram Sai Realtors — real estate consultants across Noida NCR, Gujarat & Uttarakhand. Find verified Commercial, Residential & Plots. Call +91 7293 100 100">
    <meta name="twitter:image" content="{{ asset('assets/frontend/images/home_hero_landscape_3b3a13b054_prod.jpg') }}">

    <script>
        (function () {
            var K = "chunk-reload",
                P = "_r",
                D = 1500,
                MAX = 3,
                busy = false;

            function clean() {
                var u = new URL(location.href);
                u.searchParams.delete(P);
                return u
            }
            try {
                if (new URL(location.href).searchParams.has(P)) {
                    var c = clean();
                    history.replaceState(history.state, "", c.pathname + c.search + c.hash)
                }
            } catch (e) { }
            window.__chunkRetry = function () {
                if (busy) return true;
                try {
                    var u = clean(),
                        k = K + u.pathname + u.search,
                        n = +(sessionStorage.getItem(k) || 0);
                    if (n >= MAX) return false;
                    sessionStorage.setItem(k, String(n + 1))
                } catch (e) {
                    return false
                }
                busy = true;
                u.searchParams.set(P, Date.now());
                location.replace(u.href);
                return true
            };

            function later() {
                setTimeout(window.__chunkRetry, D)
            }
            addEventListener("error", function (e) {
                var t = e.target,
                    s = t && (t.tagName === "SCRIPT" ? t.src : t.tagName === "LINK" ? t.href : "");
                if (s && s.indexOf("/_next/static/") > -1) later()
            }, true);
            addEventListener("unhandledrejection", function (e) {
                if (e.reason && e.reason.name === "ChunkLoadError") later()
            });
        })();
    </script>
    <script>
        addEventListener("error", function (e) {
            var t = e.target;
            t && t.tagName === "IMG" && t.setAttribute("data-img-failed", "")
        }, !0);
        addEventListener("load", function (e) {
            var t = e.target;
            t && t.tagName === "IMG" && t.removeAttribute("data-img-failed")
        }, !0)
    </script>
    <script src="{{ asset('assets/frontend/js/0cz1d0mv5g_q7.js.download') }}" nomodule=""></script>
    <script src="{{ asset('assets/frontend/js/0wk2ff0pzyx_h.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/0xzcpkuriityq.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/2rhvj3fmkhco9.js.download') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/2fct_5_8n75k8.css') }}">
    <script src="{{ asset('assets/frontend/js/25a-0m3pwfmb9.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/gtm.js.download') }}" async=""></script>
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/20k1izl5hijdd.css') }}">
    <script src="{{ asset('assets/frontend/js/1kufoavmiq43s.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/25z1f680s7f13.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/1ul8v4v5dfhb2.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/3e3d_z2g3-qhl.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/2figemdmnrg4x.js.download') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/0myphtf35tle7.css') }}">
    <script src="{{ asset('assets/frontend/js/3xjp5bhcpcyaq.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/05hlwhq822b_c.js.download') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/2ss3g9kazp1vl.css') }}">
    <script async="" src="{{ asset('assets/frontend/js/hotjar-6756814.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/97208821.js.download') }}" type="text/javascript" async=""
        data-ueto="ueto_7e60548ac0"></script>
    <script async="" src="{{ asset('assets/frontend/js/modules.6632067c213632187291.js.download') }}"
        charset="utf-8"></script>
    <script type="text/javascript" async="" src="{{ asset('assets/frontend/js/b0c7cb01db76e.js.download') }}"
        data-hj-csq-tag=""></script>
    <script src="{{ asset('assets/frontend/js/1300314-7e2a4b50.js.download') }}" async="" fetchpriority="high"
        crossorigin="anonymous"></script>
    <link id="sa-css" rel="stylesheet" type="text/css" href="{{ asset('assets/frontend/css/sa.css') }}" media="all">
    <script src="{{ asset('assets/frontend/js/3lpa1r7pswpi9.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/17n-4mi89qvsm.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/12p8z8mhq9jgo.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/2z2-0w3aa1721.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/1ibu5w_gga4p_.js.download') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}"></script>
    @stack('frontend-head')
</head>

<body>

    {{-- Frontend Header --}}
    @include('components.frontend.header')
    <script async src="{{ asset('assets/frontend/js/brand-entrance.js') }}"
        onerror="window.ssrBrandEntrance?.stop()"></script>

    {{-- Frontend Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Frontend Footer --}}
    @include('components.frontend.footer')

</body>

</html>