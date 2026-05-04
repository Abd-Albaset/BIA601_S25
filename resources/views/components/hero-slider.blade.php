<section class="relative max-w-full mx-auto shadow-2xl overflow-hidden">

    {{-- حاوية Swiper الرئيسية --}}
    <div class="swiper mySwiper w-full h-[300px] md:h-[500px] bg-secondary-bg">

        {{-- غلاف الشرائح --}}
        <div class="swiper-wrapper">

            {{-- حلقة Blade --}}
            @foreach($slides as $slide)

                <div class="swiper-slide relative">

                    {{-- 1. الصورة كعنصر خلفية --}}
                    <div class="absolute inset-0 bg-center"
                         style="background-image: url('{{ asset($slide->slide) }}'); background-size: contain; background-repeat: no-repeat;">                    </div>

                    {{-- 2. طبقة التعتيم السوداء --}}
                    <div class="absolute inset-0 bg-black/20 dark:bg-black/60"></div>
                    {{-- 3. المحتوى النصي --}}
                    <div class="relative container mx-auto h-full flex items-center p-6 md:p-16">
                        <div class="main__cont w-full md:w-2/3 lg:w-1/2 text-white {{ app()->getLocale() === 'ar' ? 'md:text-right' : 'md:text-left' }}">

                            <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold mb-2 leading-tight drop-shadow-lg">
                                {{app()->getLocale() === 'ar' ? $slide->title_ar : $slide->title}}
                            </h1>

                            <p class="text-base sm:text-lg md:text-xl text-gray-200 mb-4 drop-shadow-md">
                                {{app()->getLocale() === 'ar' ? $slide->slogan_ar : $slide->slogan}}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach

        </div> {{-- /swiper-wrapper --}}

        {{-- نقاط التنقل --}}
        <div class="swiper-pagination"></div>

    </div> {{-- /swiper --}}

    {{-- أزرار التنقل المخصصة (تبقى خارج Swiper) --}}

    <div id="custom-prev"
         class="absolute start-4 top-1/2 z-10 p-3 rounded-full bg-black/50 text-yellow-500 cursor-pointer
                hover:bg-black/80 transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
    </div>

    <div id="custom-next"
         class="absolute end-4 top-1/2 z-10 p-3 rounded-full bg-black/50 text-yellow-500 cursor-pointer
                hover:bg-black/80 transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
        </svg>
    </div>

</section>
