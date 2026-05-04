<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ (app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}" class="bg-primary-bg text-primary-text">
<head>
    <script>
        // Inline script to quickly check/set the mode to prevent FOUC (Flash of Unstyled Content)
        const savedTheme = localStorage.getItem('color-theme');

        // Use 'system' as the default if no preference is saved
        const defaultMode = 'system';

        if (savedTheme === 'dark' ||
            (savedTheme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) ||
            (!savedTheme && defaultMode === 'dark') ||
            (!savedTheme && defaultMode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/dark-mode.js'])

    <!-- Site Icons -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">

</head>
<body class="antialiased">

<div class="container mx-auto p-4">
    @include('partials.header')

    <main class="mt-4">
        @yield('content')
    </main>
    @stack('scripts')
</div>

</body>
</html>
