@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto bg-secondary-bg rounded-2xl shadow-lg p-6 border border-border">

    <h2 class="text-2xl font-bold text-accent-yellow mb-6 text-center">
        Edit Product
    </h2>

    <form action="{{route('admin.products.update', ['locale' => app()->getLocale(), 'product' => $product])}}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        {{-- 🟡 تاغ المنتج --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.tag') }}
            </label>
            <input type="text" name="tag"
                value="{{ old('tag') ?? $product->tag }}"
                placeholder="{{ __('app.tag_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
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
                value="{{ old('name') ?? $product->name }}"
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
                value="{{ old('name_ar') ?? $product->name_ar }}"
                placeholder="{{ __('app.ar_product_name') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('name_ar')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 الصورة المصغرة --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.thumbnail') }}
            </label>
            <div class="mb-5">
                <p class="text-sm text-secondary-text mb-3 font-semibold">Current Thumbnail:</p>

                <img src="{{ asset( $product->thumbnail) }}"
                    alt="Thumbnail"
                    {{-- ⭐️ التعديل الحاسم: تم تغيير الأبعاد إلى w-20 h-20 ⭐️ --}}
                    class="w-16 h-16 object-cover rounded-xl border border-border shadow-md
                            hover:scale-[1.05] transition-transform duration-300 ease-in-out">
            </div>

            <div class="mb-3">
                {{-- هنا يبدأ كود حقل اختيار ملف جديد (Choose File) --}}
                <label for="thumbnail" class="block text-sm font-medium text-secondary-text mb-1">
                    {{ __('app.new_thumbnail') }}
                </label>
            </div>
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
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">{{ old('description') ?? $product->description }}</textarea>
            @error('description')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                 {{ __('app.ar_description') }}
            </label>
            <textarea name="description_ar" rows="4" placeholder="{{ __('app.description_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">{{ old('description_ar') ?? $product->description_ar }}</textarea>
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

                <option value="{{ old('category_id') ?? $product->category_id }}" disabled>{{ __('app.select_a_category') }}</option>

                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ app()->getLocale() == 'en'? $category->name : $category->name_ar }}
                </option>
                @endforeach

            </select>
            @error('category_id')
            <p class="text-error-red text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- 🟡 معرض الصور --}}
        <div x-data="{
                deletedImages: [],
                  // دالة Alpine لإضافة ID الصورة المحذوفة إلى المصفوفة
                  removeImage(id) {
                if (!this.deletedImages.includes(id)) {
                    this.deletedImages.push(id);
                    }
                }
            }">

            {{-- 1. حقل الإدخال المخفي لتخزين IDs الصور المحذوفة --}}
            {{-- سيتم إرسال هذا الحقل إلى المتحكم (Controller) --}}
            <template x-for="id in deletedImages" :key="id">
                <input type="hidden" name="deleted_gallery_ids[]" :value="id">
            </template>
            {{-- 2. عرض الصور الحالية مع خيار الحذف --}}
            @if ($product->images->count())
            <div class="mb-5">
                <label class="block text-primary-text mb-2 font-medium">
                    {{ __('app.current_gallery_images') }}
                </label>
                <div class="flex flex-wrap gap-4">
                    {{-- الحلقة على علاقة الصور في النموذج. (افتراض: $product->galleryImages) --}}
                    @foreach ($product->images as $image)
                    {{-- إخفاء الصورة فورياً عند إضافتها إلى مصفوفة المحذوفات --}}
                    <div x-show="!deletedImages.includes({{ $image->id }})"
                        x-transition.opacity.duration.500
                        class="relative w-16 h-16 group transition duration-300">

                        <img src="{{ asset($image->path) }}"
                            alt="Gallery Image {{ $image->id }}"
                            class="w-full h-full object-cover rounded-lg border border-border">

                        {{-- زر الحذف كـ Overlay يظهر عند المرور بالماوس --}}
                        <button type="button"
                            @click="removeImage({{ $image->id }})"
                            title="{{ __('app.delete_image') }}"
                            class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 group-hover:opacity-100 rounded-lg transition duration-300 cursor-pointer">
                            <svg class="h-6 w-6 text-error-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.86 12.3a2 2 0 01-2 1.7H7.86a2 2 0 01-2-1.7L5 7m4 0V5a2 2 0 012-2h4a2 2 0 012 2v2m-6 0h6" />
                            </svg>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- 3. حقل رفع الصور الجديدة (الكود الذي أرسلته) --}}
            <div>
                <label class="block text-primary-text mb-2 font-medium">
                    Gallery Images (Add New)
                </label>
                <input type="file" name="gallery[]" multiple accept="image/*"
                    class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-accent-yellow file:text-dark-secondary hover:border-accent-yellow transition">
                @error('gallery[]')
                <p class="text-error-red text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>


        {{-- ===== Brand (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.brand_en') }}
            </label>
            <input type="text" name="brand_en"
                value="{{ old('brand_en', $product->brand_en) }}"
                placeholder="{{ __('app.brand_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('brand_en') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.brand_ar') }}
            </label>
            <input type="text" name="brand_ar"
                value="{{ old('brand_ar', $product->brand_ar) }}"
                placeholder="{{ __('app.brand_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('brand_ar') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Model (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.model_en') }}
            </label>
            <input type="text" name="model_en"
                value="{{ old('model_en', $product->model_en) }}"
                placeholder="{{ __('app.model_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('model_en') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.model_ar') }}
            </label>
            <input type="text" name="model_ar"
                value="{{ old('model_ar', $product->model_ar) }}"
                placeholder="{{ __('app.model_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('model_ar') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Location (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.location_en') }}
            </label>
            <input type="text" name="location_en"
                value="{{ old('location_en', $product->location_en) }}"
                placeholder="{{ __('app.location_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('location_en') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.location_ar') }}
            </label>
            <input type="text" name="location_ar"
                value="{{ old('location_ar', $product->location_ar) }}"
                placeholder="{{ __('app.location_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('location_ar') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== MFD (year) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.mfd') }}
            </label>
            <input type="number" name="mfd" min="1900" max="{{ date('Y') }}"
                value="{{ old('mfd', $product->mfd) }}"
                placeholder="{{ __('app.mfd_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('mfd') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Status (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.status_en') }}
            </label>
            <input type="text" name="status_en"
                value="{{ old('status_en', $product->status_en) }}"
                placeholder="{{ __('app.status_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('status_en') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.status_ar') }}
            </label>
            <input type="text" name="status_ar"
                value="{{ old('status_ar', $product->status_ar) }}"
                placeholder="{{ __('app.status_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('status_ar') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Engine Type ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.engine_type') }}
            </label>
            <input type="text" name="engine_type"
                value="{{ old('engine_type', $product->engine_type) }}"
                placeholder="{{ __('app.engine_type_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('engine_type') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Engine Power ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.engine_power') }}
            </label>
            <input type="text" name="engine_power"
                value="{{ old('engine_power', $product->engine_power) }}"
                placeholder="{{ __('app.engine_power_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('engine_power') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Odometer Reading ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.odometer_reading') }}
            </label>
            <input type="text" name="odometer_reading"
                value="{{ old('odometer_reading', $product->odometer_reading) }}"
                placeholder="{{ __('app.odometer_reading_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('odometer_reading') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Price ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.price') }}
            </label>
            <input type="text" name="price"
                value="{{ old('price', $product->price) }}"
                placeholder="{{ __('app.price_placeholder') }}"

                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('price') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ===== Marketing Phrase (EN / AR) ===== --}}
        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.marketing_phrase_en') }}
            </label>
            <input type="text" name="marketing_phrase_en"
                value="{{ old('marketing_phrase_en', $product->marketing_phrase_en) }}"
                placeholder="{{ __('app.marketing_phrase_en_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('marketing_phrase_en') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-primary-text mb-2 font-medium">
                {{ __('app.marketing_phrase_ar') }}
            </label>
            <input type="text" name="marketing_phrase_ar"
                value="{{ old('marketing_phrase_ar', $product->marketing_phrase_ar) }}"
                placeholder="{{ __('app.marketing_phrase_ar_placeholder') }}"
                class="w-full bg-primary-bg border border-border rounded-xl p-3 text-primary-text focus:outline-none focus:border-accent-yellow hover:border-accent-yellow transition">
            @error('marketing_phrase_ar') <p class="text-error-red text-sm mt-1">{{ $message }}</p> @enderror
        </div>


        {{-- 🟡 الأزرار --}}
        <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4">
            <x-button
                type="submit"
                title="Save Product"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' />
            <x-button
                type="button"
                href="{{ url()->previous() }}"
                title="Cancel"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
                class="!bg-transparent !text-gray-400 !border-border hover:!text-red-500 hover:!border-red-500" />
        </div>

    </form>
</div>
@endsection