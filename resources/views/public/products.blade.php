@extends('layouts.app')
@section('title', __('app.products'))

@section('content')

    <div x-data="productsFilter()" >

        <div class="md:justify-start md:w-3/4 lg:w-2/6 md:mx-auto flex items-center justify-between
        py-4 px-4 bg-secondary-bg rounded-xl shadow-inner mb-8 space-x-2 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">

            <input
                type="text"
                x-model="search"
                @input.debounce.500ms="loadProducts()"
                placeholder="{{ __('app.search') }}"
                class="w-full px-4 py-2 rounded-lg bg-secondary-bg text-primary-text border border-border focus:outline-none focus:border-accent-yellow focus:ring-2 focus:ring-accent-yellow"
            />

            <div class="relative">
                <x-button title="{{ __('app.filter')}} " @click="showCategories = !showCategories" />

                <div
                    x-show="showCategories"
                    @click.away="showCategories = false"
                    class="absolute right-0 mt-2 bg-secondary-bg p-4 rounded-xl shadow-xl w-48 space-y-2 z-40"
                >
                    {{-- All Categories --}}
                    <div
                        class="cursor-pointer p-2 hover:text-tertiary-text rounded"
                        @click="category=''; loadProducts(); showCategories=false"
                    >{{ __('app.all_categories') }}</div>

                    {{-- الفئات --}}
                    @foreach ($categories as $cat)
                        <div
                            class="cursor-pointer p-2 hover:text-tertiary-text rounded"
                            @click="category='{{ $cat->id }}'; loadProducts(); showCategories=false"
                        >
                            {{ $cat->name }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="productsContainer" class="min-h-[300px]">
            @include('public.products.partials.products_grid')
        </div>

    </div>

    <script>
        function productsFilter() {
            return {
                search: '{{ request('search', '') }}',
                category: '{{ request('category', '') }}',
                showCategories: false,

                loadProducts(pageUrl = null) {

                    let url = pageUrl
                        ? pageUrl
                        : "{{ route('products.index', ['locale' => app()->getLocale()]) }}";

                    let params = new URLSearchParams();

                    if (this.search) params.append('search', this.search);
                    if (this.category) params.append('category', this.category); // 'category' حسب الـ Controller

                    fetch(url + '?' + params.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('productsContainer').innerHTML = html;

                            document.querySelectorAll('#productsContainer .pagination a').forEach(link => {
                                link.onclick = (e) => {
                                    e.preventDefault();

                                    this.loadProducts(link.href);
                                };
                            });
                        });
                }
            }
        }
    </script>
@endsection
