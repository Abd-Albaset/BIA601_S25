@props([
    'placeholder' => __('app.search_products') ?? 'Search products...',
    'name' => 'search',
    'value' => null, // قيمة حقل البحث الحالية
])

<div {{ $attributes->merge(['class' => 'relative']) }}>

    {{-- ⭐️ التعديل هنا: نستخدم $attributes->except() لتمرير جميع الخصائص عدا تلك المحددة ⭐️ --}}
    <input
        type="search"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        value="{{ $value }}"
        {{-- تمرير جميع الخصائص المتبقية (بما في ذلك x-model و @input) إلى وسم الإدخال --}}
        {{ $attributes->except(['class', 'name', 'value'])->merge([
            'class' => 'w-full h-10 ps-10 pe-4 bg-element-bg text-white border-1 border-border rounded-xl shadow-md placeholder-text-secondary focus:outline-none focus:border-accent-yellow focus:ring-2 focus:ring-accent-yellow transition duration-200'
        ]) }}
    />

    <svg class="absolute top-1/2 start-3 transform -translate-y-1/2 w-5 h-5 text-secondary-text"
         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.197 5.197a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
</div>
