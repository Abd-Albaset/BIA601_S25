<div class="bg-secondary-bg rounded-xl shadow-xl border border-border overflow-hidden">

    {{-- رأس الجدول --}}
    <div class="grid grid-cols-12 p-4 font-semibold text-secondary-text border-b border-border">
        <div class="col-span-1">{{ __('app.id') }}</div>
        <div class="col-span-2">{{ __('app.image') }}</div>
        <div class="col-span-6">{{ __('app.name') }}</div>
        <div class="col-span-3 text-end me-3">{{ __('app.actions') }}</div>
    </div>

    {{-- صفوف المنتجات --}}
    @foreach ($products as $product)
        <div class="grid grid-cols-12 items-center p-4 hover:bg-element-bg transition duration-150 {{ !$loop->last ? 'border-b border-border' : '' }}">

            {{-- ID --}}
            <div class="col-span-1 text-sm text-secondary-text">{{ $product->id }}</div>

            {{-- الصورة المصغرة --}}
            <div class="col-span-2">
                <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded-md border border-border">
            </div>

            {{-- اسم المنتج --}}
            <div class="col-span-6 font-medium text-primary-text">{{ app()->getLocale() == 'en'? $product->name : $product->name_ar }}</div>

            {{-- أزرار الإجراءات --}}
            <div class="col-span-3 flex justify-end space-x-2 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">

                {{-- زر التعديل (Edit) --}}
                <a href="{{ route('admin.products.edit', ['locale' => app()->getLocale(), 'product' => $product->id]) }}"
                   title="{{ __('app.edit') }}"
                   class="p-2 rounded-full bg-blue-600 text-white transition duration-150
                         hover:bg-element-bg hover:text-blue-600 hover:border-blue-600 border-2 border-transparent group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.199Z" />
                    </svg>
                </a>

                {{-- زر الحذف (Delete) --}}
                <button type="button"
                        onclick="openDeleteModal('{{ route('admin.products.destroy', ['locale' => app()->getLocale(), 'product' => $product->id]) }}', '{{ $product->name }}')"
                        title="{{ __('app.delete') }}"
                        class="p-2 rounded-full bg-error-red text-white transition duration-150
                                hover:bg-element-bg hover:text-error-red hover:border-error-red border-2 border-transparent group">
                    {{-- أيقونة الحذف --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>
    @endforeach

    {{-- روابط الترقيم (Pagination Links) --}}
    <div class="p-4 border-t border-border">
        {{ $products->links() }}
    </div>
</div>
