<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Panel')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="admin-wrapper">

        {{-- Admin Header --}}
        @include('components.admin.header')

        <div class="admin-container">

            {{-- Admin Sidebar --}}
            @include('components.admin.sidebar')

            {{-- Admin Page Content --}}
            <main class="admin-content">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>