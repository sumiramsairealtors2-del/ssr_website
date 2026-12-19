<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sumiram Sai Realtors')</title>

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
