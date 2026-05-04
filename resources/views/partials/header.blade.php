<header class="text-sm">

    <div class="flex justify-between items-center pb-4">
        <div class="flex items-center space-x-2 me-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-auto">
        </div>

        <div class="flex items-center space-x-4 md:space-x-6 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }} text-primary-text">

            <!-- اللغات والثيم على نفس المستوى -->
            <x-language-switcher class="flex-shrink-0 h-10 w-10 md:h-10 md:w-10"/>
            <x-theme-toggle class="flex-shrink-0 h-10 w-10 md:h-10 md:w-10"/>
        </div>
    </div>

    <x-navigation />
</header>


