<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ (app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '| Login')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Site Icons -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">



    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/dark-mode.js'])
</head>
<body class="bg-primary-bg text-primary-text antialiased min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md sm:max-w-sm md:max-w-md bg-secondary-bg rounded-2xl shadow-lg p-4 sm:p-6 md:p-6 border border-border">

    {{-- div الصور في الوسط --}}
    <div class="flex justify-center items-center space-x-4 mb-6">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-auto sm:h-14 md:h-16">
    </div>

    <form action="{{ route('userLogin.post', ['locale' => app()->getLocale()]) }}" method="POST" class="space-y-4 sm:space-y-4 md:space-y-6">
        @csrf

        {{-- 🟡 الايميل --}}
        <div>
            <label class="block text-primary-text mb-1 font-medium text-sm sm:text-sm md:text-base">{{ ('Email') }}</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="admin@example.com"
                   class="w-full bg-primary-bg border border-border rounded-xl p-2 sm:p-3 text-primary-text text-sm sm:text-sm md:text-base focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('email')
            <p class="text-error-red text-xs sm:text-sm md:text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 كلمة المرور --}}
        <div class="relative">
            <label class="block text-primary-text mb-1 font-medium text-sm sm:text-sm md:text-base">{{ ('Password') }}</label>
            <input type="password" name="password" id="password"
                   placeholder="••••••••"
                   class="w-full bg-primary-bg border border-border rounded-xl p-2 sm:p-3 text-primary-text text-sm sm:text-sm md:text-base focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition pr-10">
            @error('password')
            <p class="text-error-red text-xs sm:text-sm md:text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 زر الدخول --}}
        <div class="flex justify-end pt-2 sm:pt-4 md:pt-4">
            <x-button
                type="submit"
                title="{{ __('Login') }}"
                class="w-full sm:w-full md:w-full"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>'
            />
        </div>

        {{-- خطأ عام --}}
        @if(session('error'))
            <p class="text-error-red mt-2 text-center text-sm sm:text-sm md:text-base">{{ session('error') }}</p>
        @endif
    </form>
</div>

</body>
</html>
