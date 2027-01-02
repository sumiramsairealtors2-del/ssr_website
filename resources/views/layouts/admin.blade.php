<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{-- Admin Header --}}
    @include('components.admin.header')
    {{-- Admin Page Content --}}
    <main class="admin-content">
        @yield('content')
    </main>
    {{-- Admin Sidebar --}}
    @include('components.admin.sidebar') 
</body>

</html>