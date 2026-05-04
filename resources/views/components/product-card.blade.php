@props(['product']) {{-- ⭐️ تم تغيير اسم الـ prop من item إلى product ⭐️ --}}

<div class="bg-element-bg rounded-lg overflow-hidden border border-border flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-accent-yellow/40">

    <div class="relative">
        {{-- Generate a mock "product" image using the ID so it's consistent --}}
        @php
            $mockImageUrl = "https://picsum.photos/seed/product-" . $product->id . "/400/300";
            // OR better: if you have *one* known product image URL, use it:
            // $mockImageUrl = "https://your-supplier.com/path/to/generic-product.jpg";
        @endphp

        <img src="{{ $mockImageUrl }}"
             alt="{{ $product->name }}"
             class="w-full h-48 object-cover">
    </div>

    <div class="p-4 flex flex-col flex-grow">
        {{-- ⭐️ جلب الاسم من حقل name ⭐️ --}}
        <h3 class="font-bold text-secondary-text mb-2">{{ app()->getLocale() == 'en'? $product->name : $product->name_ar }}</h3>

       <div class="mb-3">
    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                 bg-element-bg text-accent-yellow border border-border">
        {{-- عرض اسم الفئة باللغة المناسبة --}}
        {{ app()->getLocale() == 'en' ? $product->category->name : $product->category->name_ar }}
    </span>
</div>

        <div class="flex-grow mb-4">
            {{-- ⭐️ جلب الوصف من حقل description ⭐️ --}}
            <p class="text-secondary-text text-sm line-clamp-4">
                {{ app()->getLocale() == 'en'? $product->description : $product->description_ar }}
            </p>
        </div>

        <x-button
            {{-- ⭐️ بناء رابط التفاصيل باستخدام ID المنتج ⭐️ --}}
            :href="route('products.show', ['locale' => app()->getLocale(), 'product' => $product->id])"
            :title="__('app.view_details')"
            class="w-full mt-auto"
        />
    </div>
</div>
