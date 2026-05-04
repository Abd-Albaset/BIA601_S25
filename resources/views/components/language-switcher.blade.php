@props(['class' => ''])

{{-- العنصر الحاوي الرئيسي (سيكون الآن مجرد div بدلاً من li) --}}
<div class="relative group cursor-pointer {{ $class }}">

    {{-- الزر: استخدام <x-button> مع تمرير الأيقونة فقط لتطبيق تصميم الزر --}}
    {{-- الأيقونة هي رمز الكرة الأرضية الذي يمثل اللغة --}}
    <x-button
        :title="null"
        icon='<svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0 c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802"/></svg>'
        class="group-hover:!bg-element-bg group-hover:!text-accent-yellow !p-2 !h-10 !w-10 !rounded-lg !border-2 !border-transparent !shadow-md"
        type="button"
    />

    {{-- القائمة المنسدلة (Dropdown) --}}
    {{-- نعتمد على group-hover:block لإظهارها عند مرور الماوس على الـ div الأب --}}
    <div class="absolute {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} top-full hidden group-hover:block w-36 bg-element-bg shadow-xl z-50 border border-accent-yellow">

        <div class="p-2 text-sm text-secondary-text border-b border-border">
            {{ __('app.language') }}
        </div>

        @foreach ($locales as $localeCode => $localeName)
            <a href="{{ route($currentRouteName, array_merge($currentParams, ['locale' => $localeCode])) }}"
               class="block px-4 py-2 text-sm text-primary-text transition-colors duration-150
               @if ($localeCode === app()->getLocale())
                   bg-accent-yellow !text-black font-bold
               @else
                   hover:bg-secondary-bg
               @endif">
                {{ $localeName }}
                @if ($localeCode === app()->getLocale())
                    ({{ __('app.current') }})
                @endif
            </a>
        @endforeach
    </div>
</div>
