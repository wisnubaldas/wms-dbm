<!doctype html>
<html lang="id" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Next DBM WMS') }}</title>
    <link rel="icon" href="{{ asset(config('modernize.asset_path') . '/images/logos/favicon.png') }}"
        type="image/png">
    <link rel="stylesheet" href="{{ asset(config('modernize.asset_path') . '/css/styles.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="link-sidebar" data-sidebartype="full">
    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple img-fluid"></div>
    </div>
    
    {{-- Shell utama mengikuti struktur vertical layout Modernize. --}}
    <div id="main-wrapper">
        @include('layouts.sidebar')

        <div class="page-wrapper">
            @include('layouts.topbar')

            <main class="body-wrapper">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </main>

            @include('layouts.footer')
        </div>
    </div>

    <button class="dark-transparent sidebartoggler border-0 p-0" type="button" data-sidebar-toggle
        aria-label="Tutup navigasi" tabindex="-1"></button>
    @stack('scripts')
</body>

</html>
