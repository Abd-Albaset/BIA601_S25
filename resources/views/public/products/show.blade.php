@extends('layouts.app')


@section('title', __('app.products'))

@section('content')
<div class="container mx-auto px-4 mt-8">

    <h1 class="text-4xl font-bold text-primary-text mb-7 md:text-5xl bg-secondary-bg p-4 rounded-lg">
        {{ app()->getLocale() === 'ar' ? $product->name_ar : $product->name }}
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">

        <!-- العمود الأيسر: وصف المنتج -->
        <div class="md:col-span-5 order-3 md:order-none">
            <div class="flex flex-col h-full bg-secondary-bg p-6 rounded-lg shadow-xl">
                <h2 class="text-2xl font-semibold text-accent-yellow mb-4">
                    {{__('app.description')}}
                </h2>
                <div class="whitespace-pre-line">
                    {{ (app()->getLocale() === 'ar' ? $product->description_ar : $product->description)?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.' }}
                </div>
            </div>
        </div>

        <!-- العمود الأيمن: معرض الصور + كارد الأصفر + جدول الجوال -->
        <div class="md:col-span-7 order-1 md:order-none flex flex-col">

            <x-gallery-slider :product="$product"></x-gallery-slider>

            <!-- الكارد الأصفر مع معلومات التواصل -->
            <div class="relative mt-8 bg-accent-yellow p-6 rounded-lg shadow-xl text-center">

                {{-- رقم التعريف (ID) في الزاوية --}}
                <div class="absolute top-0 {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} bg-black text-white text-sm font-bold p-2 px-3 rounded-bl-lg rounded-tr-lg">
                    Ad: {{ $product->tag ?? $product->id }}
                </div>

                {{-- السعر --}}
                <div class="text-dark-primary mb-2 mt-4">
                    {{-- (نفترض أن لديك متغير $product->price_formatted أو $product->price) --}}
                    <span class="text-4xl md:text-5xl font-extrabold block text-dark-primary">
                        {{ $product->price ?? '' }}
                    </span>

                    {{-- العبارة التسويقية --}}
                    <p class="text-lg text-black/70 mt-1">
                        {{$product->marketing_phrase}}
                    </p>
                </div>

                <div class="mt-6 space-y-3">

                    {{-- قسم الايميل --}}
                    <div class="space-y-3">
                        {{-- Purchase Section --}}
                        <div class="space-y-3 border-b border-black/30 pb-6 mb-6">
                            <h3 class="text-xl font-semibold text-dark-primary mb-2">{{__('app.purchase_now')}}</h3>

                            <button
                                id="purchase-btn"
                                data-url="{{ route('products.purchase', ['locale' => app()->getLocale(), 'product' => $product->id]) }}"
                                class="w-full flex items-center justify-center gap-2 py-3 px-6 bg-black text-accent-yellow font-bold rounded-lg shadow-lg hover:bg-gray-800 transition-all duration-200 transform hover:scale-[1.02] active:scale-95"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                {{ __('app.buy_now') }}
                            </button>
                        </div>

                        <h3 class="text-xl font-semibold text-dark-primary mb-2">{{__('app.email_contact')}}</h3>

                        {{-- زر الايميل - الإدارة --}}
                        <x-button
                            :title="__('app.email_management')"
                            href="mailto:management@example.com"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6 text-dark-primary group-hover:text-accent-yellow"><path d="M20 4H4c-1.11 0-2 .9-2 2v12c0 1.1.89 2 2 2h16c1.11 0 2-.9 2-2V6c0-1.1-.89-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>'
                            class="shadow-md w-full bg-accent-yellow text-dark-primary border border-black hover:bg-black hover:text-accent-yellow hover:border-dark-primary" />

                        {{-- زر الايميل - المبيعات --}}
                        <x-button
                            :title="__('app.email_sales')"
                            href="mailto:sales@example.com"
                            icon='<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6 text-dark-primary group-hover:text-accent-yellow"><path d="M20 4H4c-1.11 0-2 .9-2 2v12c0 1.1.89 2 2 2h16c1.11 0 2-.9 2-2V6c0-1.1-.89-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>'
                            class="shadow-md w-full bg-accent-yellow text-dark-primary border border-black hover:bg-black hover:text-accent-yellow hover:border-dark-primary" />
                    </div>

                </div>

            </div>

{{--            <!-- جدول المواصفات للجوال فقط (مستقل) -->--}}
{{--            <div class="mt-6 block md:hidden">--}}
{{--                @include('public.products.partials.product-specifications', ['product' => $product])--}}
{{--            </div>--}}

{{--            <!-- جدول المواصفات للأجهزة الكبيرة فقط أسفل الكارد الأصفر -->--}}
{{--            <div class="mt-8 hidden md:block">--}}
{{--                @include('public.products.partials.product-specifications', ['product' => $product])--}}



<div id="image-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-90 flex items-center justify-center p-4" onclick="closeModal()">

    {{-- زر الإغلاق (X) --}}
    <button class="absolute top-4 right-4 text-white text-4xl font-light hover:text-accent-yellow transition" onclick="closeModal()">
        &times;
    </button>

    {{-- الصورة الكبيرة المعروضة داخل Modal --}}
    <img id="modal-image" src="" alt="Full size product image" class="max-w-full max-h-full object-contain" onclick="event.stopPropagation()">

</div>

@push('scripts')
                <script>
                    window.closeModal = function() {
                        document.getElementById('image-modal').classList.add('hidden');
                    }

                    document.addEventListener("DOMContentLoaded", function() {
                        // --- 1. Swiper Initialization (Keep your existing code) ---
                        const galleryThumbs = new Swiper(".swiper-thumbs", {
                            loop: false,
                            slidesPerView: 3,
                            spaceBetween: 10,
                            breakpoints: { 768: { slidesPerView: 5 } },
                        });

                        const swiper = new Swiper(".swiper-main", {
                            loop: true,
                            thumbs: { swiper: galleryThumbs },
                            navigation: { nextEl: "#custom-next", prevEl: "#custom-prev" },
                        });

                        // --- 2. Full Screen Modal Logic ---
                        const fullScreenBtn = document.getElementById('full-screen-btn');
                        if(fullScreenBtn) {
                            fullScreenBtn.addEventListener('click', function() {
                                const currentSlideDiv = swiper.slides[swiper.activeIndex].querySelector('div');
                                const style = currentSlideDiv.getAttribute('style');
                                const match = style.match(/url\(['"]?(.*?)['"]?\)/);
                                if (match && match[1]) {
                                    document.getElementById('modal-image').src = match[1];
                                    document.getElementById('image-modal').classList.remove('hidden');
                                }
                            });
                        }

                        // --- 3. Purchase Button Logic (MOVED INSIDE DOMContentLoaded) ---
                        const purchaseBtn = document.getElementById('purchase-btn');
                        if (purchaseBtn) {
                            purchaseBtn.addEventListener('click', function() {
                                const btn = this;
                                const url = btn.getAttribute('data-url');

                                btn.disabled = true;
                                const originalHtml = btn.innerHTML;
                                btn.innerHTML = '{{ __("app.processing") }}...';

                                fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json'
                                    }
                                })
                                    .then(async response => {
                                        const data = await response.json();

                                        // Check for 401 specifically
                                        if (response.status === 401) {
                                            if (data.redirect_url) {
                                                window.location.href = data.redirect_url;
                                                return; // Stop execution
                                            }
                                        }

                                        if (!response.ok) {
                                            throw new Error(data.message || 'Server error');
                                        }

                                        return data;
                                    })
                                    .then(data => {
                                        if (data) {
                                            btn.classList.remove('bg-black');
                                            btn.classList.add('bg-green-600');
                                            btn.innerHTML = '{{ __("app.purchased_successfully") }} ✅';
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Purchase Error:', error);
                                        btn.disabled = false;
                                        btn.innerHTML = originalHtml;
                                        alert('Error: ' + error.message);
                                    });
                            });
                        }

                        // --- 4. Global Events ---
                        document.addEventListener('keydown', function(event) {
                            if (event.key === 'Escape') closeModal();
                        });
                    });
                </script>
@endpush

@endsection
