@props([
    'href' => '#',
    'active' => false,
])

@php
    $liClasses = \Illuminate\Support\Arr::toCssClasses([
    'hover:bg-element-bg cursor-pointer border-b-4 border-transparent hover:border-accent-yellow transition-colors duration-200 h-full flex items-center',
    'bg-element-bg !border-accent-yellow' => $active,

]);

$aClasses = \Illuminate\Support\Arr::toCssClasses([
    'block p-4 font-medium',
    '!text-accent-yellow' => $active,
    'text-primary-text' => ! $active,

]);

@endphp

<li {{ $attributes->merge(['class' => $liClasses]) }}>
    <a href="{{ $href }}" class="{{ $aClasses }}">
        {{ $slot }}
    </a>
</li>
