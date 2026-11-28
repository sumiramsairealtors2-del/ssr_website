<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sumiram Sai Realtors')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- Frontend Header --}}
    @include('components.frontend.header')

    {{-- Frontend Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Frontend Footer --}}
    @include('components.frontend.footer')

</body>
</html>