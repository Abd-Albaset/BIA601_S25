@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
<div class="max-w-4xl mx-auto bg-secondary-bg rounded-2xl shadow-lg p-6 border border-border">

    <h2 class="text-2xl font-bold text-accent-yellow mb-6 text-center">
        {{__('app.add_new_product')}}
    </h2>

    <form action="{{route('admin.products.store', ['locale' => app()->getLocale()])}}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 🟡 تاغ المنتج --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.tag') }}
            </label>
            <textarea name="tag" rows="4" placeholder="{{ __('app.tag_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">{{ old('tag') }}</textarea>
            @error('tag')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 اسم المنتج --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.en_name') }}
            </label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="{{ __('app.en_product_name') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('name')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.ar_name') }}
            </label>
            <input type="text" name="name_ar"
                value="{{ old('name_ar') }}"
                placeholder="{{ __('app.ar_product_name') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('name_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 الصورة المصغرة --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.thumbnail') }} </label>
            <input type="file" name="thumbnail" accept="image/*"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-accent-yellow file:text-dark-secondary hover:border-accent-yellow transition">
            @error('thumbnail')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 الوصف --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.en_description') }}
            </label>
            <textarea name="description" rows="4" placeholder="{{ __('app.description_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">{{ old('description') }}</textarea>
            @error('description')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.ar_description') }}
            </label>
            <textarea name="description_ar" rows="4" placeholder="{{ __('app.description_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">{{ old('description_ar') }}</textarea>
            @error('description_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 التصنيف  --}}
        <div>
            <label for="category_id" class="block text-primary-text mb-2 font-medium">
                {{ __('app.category') }}
            </label>
            <select name="category_id" id="category_id"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">

                <option value="{{ old('category_id') }}" disabled selected>{{ __('app.select_a_category') }}</option>

                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'en'? $category->name : $category->name_ar }}
                </option>
                @endforeach

            </select>
            @error('category_id')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        {{-- ===== Brand (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.brand_en') }}
            </label>
            <input type="text" name="brand_en"
                value="{{ old('brand_en') }}"
                placeholder="{{ __('app.brand_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('brand_en')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.brand_ar') }}
            </label>
            <input type="text" name="brand_ar"
                value="{{ old('brand_ar') }}"
                placeholder="{{ __('app.brand_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('brand_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Model (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.model_en') }}
            </label>
            <input type="text" name="model_en"
                value="{{ old('model_en') }}"
                placeholder="{{ __('app.model_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('model_en')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.model_ar') }}
            </label>
            <input type="text" name="model_ar"
                value="{{ old('model_ar') }}"
                placeholder="{{ __('app.model_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('model_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Location (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.location_en') }}
            </label>
            <input type="text" name="location_en"
                value="{{ old('location_en') }}"
                placeholder="{{ __('app.location_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('location_en')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.location_ar') }}
            </label>
            <input type="text" name="location_ar"
                value="{{ old('location_ar') }}"
                placeholder="{{ __('app.location_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('location_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== MFD (year) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.mfd') }}
            </label>
            <input type="number" name="mfd" min="1900" max="{{ date('Y') }}"
                value="{{ old('mfd') }}"
                placeholder="{{ __('app.mfd_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('mfd')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Status (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.status_en') }}
            </label>
            <input type="text" name="status_en"
                value="{{ old('status_en') }}"
                placeholder="{{ __('app.status_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('status_en')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.status_ar') }}
            </label>
            <input type="text" name="status_ar"
                value="{{ old('status_ar') }}"
                placeholder="{{ __('app.status_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('status_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Engine Type ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.engine_type') }}
            </label>
            <input type="text" name="engine_type" value="{{ old('engine_type') }}"
                placeholder="{{ __('app.engine_type_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('engine_type')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Engine Power ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.engine_power') }}
            </label>
            <input type="text" name="engine_power"
                value="{{ old('engine_power') }}"
                placeholder="{{ __('app.engine_power_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('engine_power')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Odometer Reading ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.odometer_reading') }}
            </label>
            <input type="text" name="odometer_reading"
                value="{{ old('odometer_reading') }}"
                placeholder="{{ __('app.odometer_reading_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('odometer_reading')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Price ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.price') }}
            </label>
            <input type="text" name="price"
                value="{{ old('price') }}"
                placeholder="{{ __('app.price_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('price')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- ===== Marketing Phrase (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.marketing_phrase_en') }}
            </label>
            <input type="text" name="marketing_phrase_en"
                value="{{ old('marketing_phrase_en') }}"
                placeholder="{{ __('app.marketing_phrase_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('marketing_phrase_en')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.marketing_phrase_ar') }}
            </label>
            <input type="text" name="marketing_phrase_ar"
                value="{{ old('marketing_phrase_ar') }}"
                placeholder="{{ __('app.marketing_phrase_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('marketing_phrase_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- 🟡 معرض الصور --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.gallery_images') }}
            </label>
            <input type="file" name="gallery[]" multiple accept="image/*"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-accent-yellow file:text-dark-secondary hover:border-accent-yellow transition">
            @error('gallery[]')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 الأزرار --}}
        <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4">
            <x-button
                type="submit"
                title="{{__('app.save_product')}}"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' />
            <x-button
                type="button"
                href="{{ url()->previous() }}"
                title="{{__('app.cancel')}}"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
                class="!bg-transparent !text-gray-400 !border-border hover:!text-red-500 hover:!border-red-500" />
        </div>

    </form>
</div>
@endsection