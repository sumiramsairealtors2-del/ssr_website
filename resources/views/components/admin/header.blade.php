<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Overview – Dashboard</title>
    <meta name="description" content="A free admin dashboard template built with Hummingbird UI and Tailwind CSS." />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/LOGO.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" />
    <script>
        // apply the saved / system color mode before first paint to avoid a flash
        document.documentElement.classList.toggle(
            'dark',
            localStorage.theme === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
        );
    </script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main-Bx65roKN.css') }}">

    <!-- JavaScript -->
    <script defer src="{{ asset('assets/admin/js/main-CWETtsia.js') }}"></script>
    <script defer src="{{ asset('assets/admin/js/index-B2hYmaoJ.js') }}"></script>

</head>

<body class="bg-muted dark:bg-default">
    <div class="lg:grid lg:grid-cols-[16rem_1fr]">
        <aside
            class="offcanvas-lg offcanvas-start w-64 border-subtle bg-subtle lg:sticky lg:top-0 lg:h-dvh lg:border-e"
            tabindex="-1"
            id="sidebar"
            aria-label="Main navigation">
            <div class="flex h-full flex-col">
                <div class="flex h-(--topbar-height) shrink-0 items-center justify-between px-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-default no-underline flex items-center gap-2">
                        <svg class="w-9" xmlns="http://www.w3.org/2000/svg" width="50" height="39" viewBox="0 0 50 39" fill="none" id="Logo">
                            <img src="{{ asset('images/logo.png') }}" alt="Sumiram Sai Realtors" class="site-logo">
                        </svg>

                    </a>
                    <button
                        type="button"
                        class="btn btn-icon lg:hidden -me-3"
                        data-bs-dismiss="offcanvas"
                        data-bs-target="#sidebar"
                        aria-label="Close navigation">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg> </button>
                </div>

                <nav class="grow overflow-y-auto px-4 pb-6">


                    <div class="list-group gap-1 bg-transparent">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="list-group-item list-group-item-action flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm active font-medium hover:bg-primary-lighter"
                            aria-current="page">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="9" x="3" y="3" rx="1" />
                                <rect width="7" height="5" x="14" y="3" rx="1" />
                                <rect width="7" height="9" x="14" y="12" rx="1" />
                                <rect width="7" height="5" x="3" y="16" rx="1" />
                            </svg> Dashboard
                        </a>
                        <!-- <button
                            type="button"
                            class="list-group-item list-group-item-action flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm text-muted [&[aria-expanded=true]>svg:last-child]:rotate-180"
                            data-bs-toggle="collapse"
                            data-bs-target="#nav-0-1"
                            aria-expanded="true"
                            aria-controls="nav-0-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="16" r="1" />
                                <rect x="3" y="10" width="18" height="12" rx="2" />
                                <path d="M7 10V7a5 5 0 0 1 10 0v3" />
                            </svg> Authentication
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="ms-auto transition-transform" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg> </button>
                        <div class="collapse show" id="nav-0-1">
                            <div class="flex flex-col gap-1 pt-1">
                                <a
                                    href="#"
                                    class="list-group-item list-group-item-action rounded-lg border-0 py-2 ps-11.5 text-sm text-muted">
                                    Sign In
                                </a>
                                <a
                                    href="{{ route('login') }}l"
                                    class="list-group-item list-group-item-action rounded-lg border-0 py-2 ps-11.5 text-sm text-muted">
                                    Sign Up
                                </a>
                                <a
                                    href="{{ route('logout') }}"
                                    class="list-group-item list-group-item-action rounded-lg border-0 py-2 ps-11.5 text-sm text-muted">
                                    Sign Out
                                </a>
                            </div>
                        </div> -->
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                <path d="M12 22V12" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <path d="m7.5 4.27 9 5.15" />
                            </svg> Products
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                            </svg> Favorites
                        </span>
                        <!-- <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                                <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                            </svg> Inbox
                        </span> -->
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 5h10" />
                                <path d="M11 12h10" />
                                <path d="M11 19h10" />
                                <path d="M4 4h1v5" />
                                <path d="M4 9h2" />
                                <path d="M6.5 20H3.4c0-1 2.6-1.925 2.6-3.5a1.5 1.5 0 0 0-2.6-1.02" />
                            </svg> Order Lists
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3-4.03 2.42Z" />
                                <path d="m7 16.5-4.74-2.85" />
                                <path d="m7 16.5 5-3" />
                                <path d="M7 16.5v5.17" />
                                <path d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5l-5 3Z" />
                                <path d="m17 16.5-5-3" />
                                <path d="m17 16.5 4.74-2.85" />
                                <path d="M17 16.5v5.17" />
                                <path d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0l-3 1.8Z" />
                                <path d="M12 8 7.26 5.15" />
                                <path d="m12 8 4.74-2.85" />
                                <path d="M12 13.5V8" />
                            </svg> Product Stock
                        </span>
                    </div>
                    <hr class="my-4 border-subtle" />
                    <p class="mb-2 px-3 text-xs font-medium text-subtle uppercase">Pages</p>
                    <div class="list-group gap-1 bg-transparent">
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                                <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                            </svg> Pricing
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 2v3" />
                                <path d="M16 2v3" />
                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                <path d="M3 9h18" />
                            </svg> Calender
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M13 5h8" />
                                <path d="M13 12h8" />
                                <path d="M13 19h8" />
                                <path d="m3 17 2 2 4-4" />
                                <rect x="3" y="4" width="6" height="6" rx="1" />
                            </svg> To-Do
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 2v2" />
                                <path d="M7 21v-2a2 2 0 012-2h6a2 2 0 012 2v2" />
                                <path d="M8 2v2" />
                                <circle cx="12" cy="10" r="3" />
                                <rect x="3" y="3" width="18" height="18" rx="2" />
                            </svg> Contact
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z" />
                                <path d="M14 2v5a1 1 0 0 0 1 1h5" />
                                <path d="M10 9H8" />
                                <path d="M16 13H8" />
                                <path d="M16 17H8" />
                            </svg> Invoice
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="7" x="3" y="3" rx="1" />
                                <rect width="7" height="7" x="14" y="3" rx="1" />
                                <rect width="7" height="7" x="14" y="14" rx="1" />
                                <rect width="7" height="7" x="3" y="14" rx="1" />
                            </svg> UI Elements
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <circle cx="9" cy="7" r="4" />
                            </svg> Team
                        </span>
                        <span class="list-group-item disabled flex items-center gap-3 rounded-lg border-0 py-2.5 text-sm" aria-disabled="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v18" />
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M3 9h18" />
                                <path d="M3 15h18" />
                            </svg> Table
                        </span>
                    </div>
                    <hr class="my-4 border-subtle" />

                    <div class="list-group gap-1 bg-transparent">

                        <!-- Settings -->
                        <a href="{{ route('admin.settings.index') }}"
                            class="block px-4 py-3 rounded-lg hover:bg-gray-700
                             {{ request()->routeIs('admin.settings.*') ? 'bg-gray-700' : '' }}">

                            <i class="fa-solid fa-gear me-2"></i>
                            Settings

                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="list-group-item list-group-item-action flex w-100 items-center gap-3 rounded-lg border-0 bg-transparent py-2.5 text-start text-sm text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m16 17 5-5-5-5" />
                                    <path d="M21 12H9" />
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>
        <div class="flex min-h-dvh min-w-0 flex-col">
            <header class="sticky top-0 z-10 bg-muted dark:bg-default">
                <div class="flex h-(--topbar-height) items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-1 items-center gap-3">
                        <button
                            type="button"
                            class="btn btn-icon lg:hidden"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#sidebar"
                            aria-controls="sidebar"
                            aria-label="Open navigation">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 5h16" />
                                <path d="M4 12h16" />
                                <path d="M4 19h16" />
                            </svg> </button>

                        <h1 class="sr-only">Overview</h1>

                        <form class="hidden w-full max-w-md md:block" role="search" action="#">
                            <div class="input-group-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="form-control-icon-start" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m21 21-4.34-4.34" />
                                    <circle cx="11" cy="11" r="8" />
                                </svg> <input type="search" class="form-control rounded-full" placeholder="Search" aria-label="Search" />
                            </div>
                        </form>
                    </div>

                    <div class="flex flex-1 items-center justify-end gap-1 sm:gap-3">
                        <div class="dropdown">
                            <button
                                type="button"
                                class="btn btn-circle btn-text-neutral relative"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Notifications">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.268 21a2 2 0 0 0 3.464 0" />
                                    <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
                                </svg> <span class="badge badge-danger absolute -top-0.5 -end-0.5 px-1.5">3</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end w-72 p-0">
                                <p class="border-b border-subtle px-4 py-3 text-sm font-semibold text-default">Notifications</p>
                                <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-3">
                                    <span class="avatar avatar-sm">
                                        <span class="avatar-name rounded-full bg-primary-lighter text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                                <path d="M12 22V12" />
                                                <polyline points="3.29 7 12 12 20.71 7" />
                                                <path d="m7.5 4.27 9 5.15" />
                                            </svg> </span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm text-default">New order #10293</span>
                                        <span class="block text-xs text-muted">2 min ago</span>
                                    </span>
                                </a>
                                <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-3">
                                    <span class="avatar avatar-sm">
                                        <span class="avatar-name rounded-full bg-success-lighter text-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                                <circle cx="9" cy="7" r="4" />
                                            </svg> </span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm text-default">12 new users signed up</span>
                                        <span class="block text-xs text-muted">1 hour ago</span>
                                    </span>
                                </a>
                                <a href="#" class="dropdown-item flex items-center gap-3 px-4 py-3">
                                    <span class="avatar avatar-sm">
                                        <span class="avatar-name rounded-full bg-warning-lighter text-warning">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M12 6v6l4 2" />
                                            </svg> </span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm text-default">5 orders are pending</span>
                                        <span class="block text-xs text-muted">3 hours ago</span>
                                    </span>
                                </a>
                                <a href="#" class="block border-t border-subtle py-2.5 text-center text-sm text-primary no-underline hover:bg-muted">See all</a>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn btn-circle btn-text-neutral"
                            data-theme-toggle-btn
                            aria-label="Toggle light/dark mode">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="dark:hidden " aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401" />
                            </svg> <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="hidden dark:block" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2" />
                                <path d="M12 20v2" />
                                <path d="m4.93 4.93 1.41 1.41" />
                                <path d="m17.66 17.66 1.41 1.41" />
                                <path d="M2 12h2" />
                                <path d="M20 12h2" />
                                <path d="m6.34 17.66-1.41 1.41" />
                                <path d="m19.07 4.93-1.41 1.41" />
                            </svg> </button>

                        <div class="dropdown">
                            <button
                                type="button"
                                class="flex items-center gap-3 rounded-full p-1 text-start sm:pe-2"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Account menu">
                                @php
                                $admin = Auth::user();
                                @endphp

                                <span class="avatar avatar-sm">
                                    <img
                                        src="{{ $admin && $admin->profile_image
            ? asset('storage/' . $admin->profile_image)
            : asset('assets/admin/images/avatar_1.webp') }}"
                                        alt="{{ $admin->name ?? 'Admin' }}"
                                        class="rounded-full" />
                                </span>

                                <span class="leading-tight whitespace-nowrap sm:block">
                                    <span class="block text-sm font-semibold text-default leading-tight">
                                        {{ $admin->name ?? 'Admin' }}
                                    </span>

                                    <span class="block text-xs text-muted leading-tight">
                                        {{ $admin->role ?? 'Admin' }}
                                    </span>
                                </span>
                                <span class=" text-muted sm:block"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item flex items-center gap-2"
                                        href="{{ route('profile.edit') }}">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="16" height="16"
                                            aria-hidden="true"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">

                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />

                                        </svg>

                                        Profile
                                    </a>
                                </li>
                                <li><a class="dropdown-item flex items-center gap-2" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                                            <rect x="2" y="4" width="20" height="16" rx="2" />
                                        </svg> Inbox</a></li>
                                <li><a class="dropdown-item flex items-center gap-2" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg> Settings</a></li>
                                <li>
                                    <hr class="dropdown-divider" />
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item flex w-100 items-center gap-2 border-0 bg-transparent text-start">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m16 17 5-5-5-5" />
                                                <path d="M21 12H9" />
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            </svg>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>