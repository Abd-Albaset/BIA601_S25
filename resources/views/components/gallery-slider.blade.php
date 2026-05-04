    <section class="relative w-full max-w-4xl mx-auto shadow-2xl  rounded-2xl">

    {{-- حاوية Swiper الرئيسية --}}
        <div class="swiper swiper-main w-full h-[300px] md:h-[500px] lg:h-[600px] bg-secondary-bg rounded-2xl overflow-hidden">
            {{-- شريط رقم الصورة فوق السلايدر --}}
{{--            <div id="image-counter"--}}
{{--                 class="absolute bottom-0 left-0 w-full py-2 text-center text-accent-yellow text-lg font-bold--}}
{{--            bg-black/40 backdrop-blur-sm shadow-[0_-4px_10px_rgba(0,0,0,0.4)] z-30 pointer-events-none">--}}
{{--                1 / {{ count($images) }}--}}
{{--            </div>--}}

            {{-- غلاف الشرائح --}}
            <div class="swiper-wrapper">
                {{-- Generate 5 mock slides --}}
                @foreach(range(1, 5) as $index)
                    <div class="swiper-slide relative" data-image="https://picsum.photos/1200/800?random={{ $index }}">
                        {{-- Mock image using Picsum --}}
                        <div class="absolute inset-0 bg-cover bg-center"
                             style="background-image: url('https://picsum.photos/1200/800?random={{ $index }}'); background-size: contain; background-repeat: no-repeat;">
                        </div>
                    </div>
                @endforeach
            </div> {{-- /swiper-wrapper --}}

            <button id="download-btn"
                    class="absolute top-4 start-4 z-10 p-2 rounded-full bg-black/50 text-white cursor-pointer
                        hover:bg-black/80 transition shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12l-4.5 4.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
            </button>


            {{-- زر عرض الصورة بالحجم الكامل (Full Screen) --}}
            <button id="full-screen-btn" class="absolute hidden md:flex top-4 end-4 z-10 p-2 rounded-full bg-black/50 text-white cursor-pointer hover:bg-black/80 transition shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                </svg>
            </button>




            {{-- نقاط التنقل --}}
{{--            <div class="swiper-pagination"></div>--}}

        </div> {{-- /swiper-main --}}

        <div class="swiper swiper-thumbs mt-4 px-4 pb-4">
            <div class="swiper-wrapper">
                @foreach($images as $image)
                <div class="swiper-slide !w-[calc(100%/3 - 10px)] md:!w-[calc(100%/5 - 10px)] cursor-pointer opacity-60 rounded-lg overflow-hidden border-2 border-transparent transition duration-300 hover:opacity-100 swiper-thumb-item">
                    <img src="{{ asset($image->path) }}" alt="Thumbnail" class="w-full h-20 object-cover">
                </div>
                @endforeach
            </div>
        </div> {{-- /swiper-thumbs --}}

{{-- أزرار التنقل المخصصة --}}
<div id="custom-prev"
     class="absolute start-4 top-1/2 z-10 p-3 rounded-full bg-element-bg text-accent-yellow cursor-pointer 
            hover:bg-accent-yellow hover:text-white transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block border border-border">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
         class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
    </svg>
</div>

<div id="custom-next"
     class="absolute end-4 top-1/2 z-10 p-3 rounded-full bg-element-bg text-accent-yellow cursor-pointer 
            hover:bg-accent-yellow hover:text-white transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block border border-border">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
         class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
    </svg>
</div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {

                // ======================
                // 🔵 السلايدر الأساسي والثمبز
                // ======================
                const total = {{ count($images) }};
                const counter = document.getElementById("image-counter");

                const thumbsSwiper = new Swiper('.swiper-thumbs', {
                    slidesPerView: 5,
                    spaceBetween: 10,
                    watchSlidesProgress: true,
                });

                const mainSwiper = new Swiper('.swiper-main', {
                    loop: true,
                    thumbs: { swiper: thumbsSwiper },
                    navigation: {
                        nextEl: '#custom-next',
                        prevEl: '#custom-prev'
                    },
                    on: {
                        slideChange() {
                            const current = this.realIndex + 1;
                            counter.textContent = `${current} / ${total}`;
                        }
                    }
                });

                thumbsSwiper.on('click', () => {
                    const index = thumbsSwiper.clickedIndex;
                    if (index !== undefined) {
                        counter.textContent = `${index + 1} / ${total}`;
                    }
                });

                // ======================
                // 🟢 زر التحميل
                // ======================
                const downloadBtn = document.getElementById("download-btn");

                downloadBtn.addEventListener("click", () => {

                    const index = mainSwiper.realIndex;

                    const slides = document.querySelectorAll(
                        ".swiper-main .swiper-slide:not(.swiper-slide-duplicate)"
                    );

                    const realSlide = slides[index];

                    const imageUrl = realSlide.getAttribute("data-image");

                    const a = document.createElement("a");
                    a.href = imageUrl;
                    a.download = imageUrl.split("/").pop();
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                });

            });
        </script>

    </section>
