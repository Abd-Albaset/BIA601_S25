@extends('layouts.app')

@section('title', __('app.home'))

@section('content')

   <x-hero-slider></x-hero-slider>
   <div class="w-full bg-primary-bg h-12 md:h-16"></div>
   <section id="about" class="w-full py-12 bg-secondary-bg">
       <div class="max-w-5xl mx-auto px-6 text-center space-y-6">

           <h2 class="text-3xl font-bold text-accent-yellow">
               {{ __('app.about_us') }}
           </h2>

           <p class="text-primary-text leading-relaxed text-lg {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }} md:text-center">
               {{ __('app.about_us_content') ?? 'Enter your About Us content here.' }}
           </p>

       </div>
   </section>

   <section id="contact" class="w-full py-12 bg-primary-bg">
       <div class="max-w-5xl mx-auto px-6 text-center space-y-6">

           <h2 class="text-3xl font-bold text-accent-yellow">
               {{ __('app.contact_us') }}
           </h2>

           <p class="text-secondary-text">
               {{ __('app.contact_subtitle') ?? 'Feel free to reach out to us anytime.' }}
           </p>

           {{-- الأزرار --}}
           <div class="flex flex-col md:flex-row items-center justify-center gap-6 mt-8">

               <x-button
                   :title="__('app.contact_email')"
                   href="mailto:sale@example.com"
                   icon='<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6 text-dark-primary group-hover:text-accent-yellow"><path d="M20 4H4c-1.11 0-2 .9-2 2v12c0 1.1.89 2 2 2h16c1.11 0 2-.9 2-2V6c0-1.1-.89-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>'
                   class="shadow-md !px-4"
               />
           </div>
       </div>
   </section>


   @push('scripts')
       <script>
           document.addEventListener('DOMContentLoaded', function() {
               const swiperElement = document.querySelector(".mySwiper");

               const nextButton = document.getElementById('custom-next');
               const prevButton = document.getElementById('custom-prev');

               if (swiperElement && swiperElement.querySelector('.swiper-slide') && nextButton && prevButton) {

                   const swiper = new Swiper(".mySwiper", {
                       direction: "horizontal",
                       loop: true,
                       speed: 1000,

                       pagination: {
                           el: ".swiper-pagination",
                           clickable: true,
                           bulletActiveClass: 'swiper-pagination-bullet-active !bg-yellow-500',
                           bulletClass: 'swiper-pagination-bullet w-3 h-3 bg-gray-400/50 rounded-full mx-1 transition duration-300',
                       },

                       navigation: {
                           nextEl: "#custom-next",
                           prevEl: "#custom-prev",
                       },

                       autoplay: {
                           delay: 5000,
                           disableOnInteraction: false,
                       },

                       effect: "slide",
                   });
               }
           });
       </script>
   @endpush
@endsection
