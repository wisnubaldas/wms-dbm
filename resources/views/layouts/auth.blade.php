<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'WMS Admin') }} - @yield('title', 'Login')</title>

    <!-- Core Css -->
    <link rel="stylesheet" href="{{ asset(config('modernize.asset_path') . '/css/styles.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple img-fluid"></div>
    </div>
    <div id="main-wrapper" class="auth-customizer-none">
        @yield('content')
    </div>

    <!-- Global Config -->
    <script>
        window.WMS_Config = {
            csrfToken: "{{ csrf_token() }}",
            baseUrl: "{{ url('/') }}",
            apiUrl: "{{ url('/api') }}"
        };
    </script>
</body>
</html>
