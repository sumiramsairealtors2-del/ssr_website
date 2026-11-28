
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sumiram Sai Realtors') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Common Authentication CSS -->
    @vite([
        'resources/css/app.css',
        'resources/css/auth/common.css',
        'resources/js/app.js'
    ])
</head>

<body class="font-sans antialiased">

    <div class="auth-page">

        <div class="auth-card">

            <!-- Company Logo -->
            <div class="auth-logo">
                <a href="{{ url('/') }}">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Sumiram Sai Realtors"
                    >
                </a>
            </div>

            <!-- Authentication Form -->
            {{ $slot }}

        </div>

    </div>

</body>
</html>
