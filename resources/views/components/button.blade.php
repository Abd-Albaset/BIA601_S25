    @props([
        'title' => null,
        'href' => null,
        'icon' => null,
        'type' => 'button'
    ])

    @php
        // --- 1. تحديد نوع العنصر (Tag) ---
        $tag = is_null($href) ? 'button' : 'a';
        $isButton = $tag === 'button';

        // --- 2. كلاسات التصميم الرئيسية ---
        $baseClasses = 'transition-colors duration-200 cursor-pointer flex items-center justify-center font-bold text-sm rounded-lg border-2 border-transparent group';
        $styleClasses = 'bg-button-yellow text-black hover:bg-element-bg hover:text-accent-yellow hover:border-accent-yellow';

        // --- 3. padding ديناميكي ---
        $defaultPadding = ($icon && is_null($title)) ? 'p-4 h-full' : 'px-6 py-2';

        // --- 4. تباعد الأيقونة والنص ---
        $gapClass = ($icon && $title) ? 'space-x-2' : '';
        $rtlClass = (app()->getLocale() === 'ar') ? 'space-x-reverse' : '';

        // --- 5. دمج الكلاسات ---
        $finalClasses = trim($defaultPadding . ' ' . $baseClasses . ' ' . $styleClasses . ' ' . $gapClass . ' ' . $rtlClass);

        // --- 6. إعداد الخصائص ---
        $attrs = ['class' => $finalClasses];
        if ($isButton) {
            $attrs['type'] = $type;
        } else {
            $attrs['href'] = $href;
        }
    @endphp

    <{{ $tag }} {{ $attributes->merge($attrs) }}>
    @if ($icon)
        <span class="w-6 h-6 transition-colors duration-200">
                {!! $icon !!}
            </span>
    @endif

    @if ($title)
        <span>{{ $title }}</span>
    @endif
    </{{ $tag }}>
