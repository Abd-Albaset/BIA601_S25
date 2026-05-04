<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ (app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}">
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

    <!-- Site Icons -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">


    <title>@yield('title', 'Admin Panel')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/dark-mode.js'])

</head>
<body class="font-sans bg-primary-bg antialiased text-primary-text">
<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    <aside id="sidebar"
           class="bg-secondary-bg w-64 flex-shrink-0 text-primary-text flex flex-col pt-4 pb-8 overflow-y-auto shadow-xl z-30 lg:z-auto
                  fixed inset-y-0 {{ (app()->getLocale() === 'ar') ? 'right-0' : 'left-0' }} transform lg:relative lg:translate-x-0
                  transition duration-300 ease-in-out"
           :class="{
               'translate-x-0': sidebarOpen,
               '{{ (app()->getLocale() === 'ar') ? 'translate-x-full' : '-translate-x-full' }}': !sidebarOpen
           }">

        {{-- الشعار --}}
        <div class="flex items-center space-x-2 ms-2">

            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-auto">

        </div>

        {{-- قائمة التنقل (Navigation) --}}
        <nav class="flex-grow mt-6">
            <ul class="space-y-1">
                {{-- 1. Products (Dashboard) --}}
                <li class="px-3">
                    <a href="{{ route('admin.products', ['locale' => app()->getLocale()]) }}"
                       class="flex items-center p-3 rounded-lg transition duration-150
                           {{ request()->routeIs('admin.products') ? 'bg-accent-yellow text-dark-secondary font-semibold' : 'text-secondary-text hover:bg-element-bg hover:text-accent-yellow' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ (app()->getLocale() === 'ar') ? 'ml-3' : 'mr-3' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h7v9H3V3zM14 3h7v5h-7V3zM14 12h7v9h-7v-9zM3 16h7v5H3v-5z"/></svg>
                        {{ __('app.products') ?? 'products' }}
                    </a>
                </li>
                {{-- 2. Slides --}}
                <li class="px-3">
                    <a href="{{ route('admin.slide', ['locale' => app()->getLocale()]) }}"
                       class="flex items-center p-3 rounded-lg transition duration-150
                        {{ request()->routeIs('admin.slide') ? 'bg-accent-yellow text-dark-secondary font-semibold' : 'text-secondary-text hover:bg-element-bg hover:text-accent-yellow' }}">
                        {{-- ⭐️ الأيقونة الجديدة (Library Photo) ⭐️ --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 {{ (app()->getLocale() === 'ar') ? 'ml-3' : 'mr-3' }} icon icon-tabler icons-tabler-outline icon-tabler-library-photo">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 3m0 2.667a2.667 2.667 0 0 1 2.667 -2.667h8.666a2.667 2.667 0 0 1 2.667 2.667v8.666a2.667 2.667 0 0 1 -2.667 2.667h-8.666a2.667 2.667 0 0 1 -2.667 -2.667z" />
                            <path d="M4.012 7.26a2.005 2.005 0 0 0 -1.012 1.737v10c0 1.1 .9 2 2 2h10c.75 0 1.158 -.385 1.5 -1" />
                            <path d="M17 7h.01" />
                            <path d="M7 13l3.644 -3.644a1.21 1.21 0 0 1 1.712 0l3.644 3.644" />
                            <path d="M15 12l1.644 -1.644a1.21 1.21 0 0 1 1.712 0l2.644 2.644" />
                        </svg>
                        {{ __('app.slide') ?? 'slide' }}
                    </a>
                </li>
                {{-- 3. Categories <<Editing Needed>>--}}
                <li class="px-3">
                    <a href="{{ route('admin.categories', ['locale' => app()->getLocale()]) }}"
                       class="flex items-center p-3 rounded-lg transition duration-150
                        {{ request()->routeIs('admin.categories') ? 'bg-accent-yellow text-dark-secondary font-semibold' : 'text-secondary-text hover:bg-element-bg hover:text-accent-yellow' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 {{ (app()->getLocale() === 'ar') ? 'ml-3' : 'mr-3' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        {{ __('app.categories') ?? 'Categories' }}
                    </a>
                </li>
                {{-- 4. Sign Out --}}
                <li class="mt-4 px-3">
                    <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <x-button
                            type="submit"
                            title="Sign Out"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>'
                            class="!bg-transparent !text-secondary-text !shadow-none !border-transparent hover:!bg-element-bg hover:!text-error-red !py-3 !px-3 !justify-start !w-full"
                        />
                    </form>
                </li>
            </ul>
        </nav>
    </aside>

    <div x-show="sidebarOpen"
         x-transition:opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-primary-bg opacity-75 z-20 lg:hidden">
    </div>


    <div class="flex-1 flex flex-col overflow-y-auto">

        <header class="flex items-center justify-between lg:justify-end bg-secondary-bg p-4 shadow-md border-b border-border lg:px-6">

            <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg text-primary-text hover:bg-element-bg hover:text-accent-yellow transition duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>

            <div class="flex items-center gap-4">
                <x-language-switcher class="!ms-2" />
                <x-theme-toggle />
            </div>
        </header>

        <main class="p-4 lg:p-6 flex-1">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
