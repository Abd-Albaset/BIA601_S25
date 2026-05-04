@extends('layouts.admin')

@section('title', 'Add Slide')

@section('content')
    <div class="max-w-4xl mx-auto bg-secondary-bg rounded-2xl shadow-lg p-6 border border-border">

        <h2 class="text-2xl font-bold text-accent-yellow mb-6 text-center">
            {{ __('app.add_new_slide') }}
        </h2>

        <form action="{{route('admin.slides.store', ['locale' => app()->getLocale()])}}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- 🟡 عنوان الشريحة --}}
            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.en_title') }}
                </label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="{{ __('app.en_slide_title') }}"
                       class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
                @error('title')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.ar_title') }}
                </label>
                <input type="text" name="title_ar"
                       value="{{ old('title_ar') }}"
                       placeholder="{{ __('app.ar_slide_title') }}"
                       class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
                @error('title_ar')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 🟡 عبارة الشريحة --}}
            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.en_slogan') }}
                </label>
                <input type="text" name="slogan"
                       value="{{ old('slogan') }}"
                       placeholder="{{ __('app.en_slide_slogan') }}"
                       class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
                @error('slogan')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.ar_slogan') }}
                </label>
                <input type="text" name="slogan_ar"
                       value="{{ old('slogan_ar') }}"
                       placeholder="{{ __('app.ar_slide_slogan') }}"
                       class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
                @error('slogan_ar')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 🟡 الصورة  --}}
            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.slide') }}                </label>
                <input type="file" name="slide" accept="image/*"
                       class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-accent-yellow file:text-dark-secondary hover:border-accent-yellow transition">
                @error('slide')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 🟡 الأزرار --}}
            <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4">
                <x-button
                    type="submit"
                    title="{{ __('app.save_slide') }}"
                    icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>'
                />
                <x-button
                    type="button"
                    href="{{ url()->previous() }}"
                    title="{{ __('app.cancel') }}"
                    icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
                    class="!bg-transparent !text-gray-400 !border-border hover:!text-red-500 hover:!border-red-500"
                />
            </div>

        </form>
    </div>
@endsection
