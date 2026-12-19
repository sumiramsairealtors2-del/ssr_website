
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ config('app.name', 'Sumiram Sai Realtors') }}
    </title>

    <!-- Google Font -->
     <link rel="icon" type="image/svg+xml" href="{{ asset('assets/admin/favicon.svg') }}"/>
     <link rel="icon" type="image/svg+xml" href="{{ asset('assets/admin/favicon.svg') }}"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet"
    >

    <!-- Theme initialization -->
    <script>
        document.documentElement.classList.toggle(
            'dark',
            localStorage.theme === 'dark' ||
            (!('theme' in localStorage) &&
            window.matchMedia('(prefers-color-scheme: dark)').matches)
        );
    </script>

    <!-- HumDash CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('assets/admin/css/main-Bx65roKN.css') }}"
    >
 <link
        rel="stylesheet"
        href="{{ asset('assets/admin/css/register.css') }}"
    >
     <link
        rel="stylesheet"
        href="{{ asset('assets/admin/css/style.css') }}"
    >
    <!-- HumDash JS -->
    <script
        defer
        src="{{ asset('assets/admin/js/main-CWETtsia.js') }}"
    ></script>

    <!-- Laravel Vite -->
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
        
    ])

</head>

<body class="overflow-x-clip font-sans antialiased">

    <!-- Background Video -->
    <div
        class="pointer-events-none fixed inset-0 -z-10 overflow-hidden"
        aria-hidden="true"
    >
        <video
            src="{{ asset('assets/admin/videos/blend.mp4') }}"
            class="absolute inset-0 size-full max-w-none object-cover"
            autoplay
            muted
            loop
            playsinline
        ></video>
    </div>

    <!-- Theme Toggle -->
    <button
        type="button"
        class="btn btn-icon fixed end-4 top-4 text-white"
        data-theme-toggle-btn
        aria-label="Toggle light/dark mode"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            class="dark:hidden"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"/>
        </svg>

        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            class="hidden dark:block"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2"/>
            <path d="M12 20v2"/>
            <path d="m4.93 4.93 1.41 1.41"/>
            <path d="m17.66 17.66 1.41 1.41"/>
            <path d="M2 12h2"/>
            <path d="M20 12h2"/>
            <path d="m6.34 17.66-1.41 1.41"/>
            <path d="m19.07 4.93-1.41 1.41"/>
        </svg>
    </button>

    <!-- Authentication Content -->
    <div class="auth-page">
        <div class="auth-card">
            <!-- Laravel Authentication Form -->
            {{ $slot }}

        </div>
    </div>

</body>
</html>
