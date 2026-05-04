@extends('layouts.admin')

@section('title', __('app.slides_management'))

@section('content')

    @if(session('success'))
        <div id="success-alert"
             class="bg-green-600/20 border-l-4 border-green-500 text-green-100 p-4 rounded-lg mb-6 shadow-lg"
             role="alert">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 me-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div x-data="slidesFilter()" x-init="loadSlides()">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-semibold text-primary-text">{{ __('app.all_slides') }}</h1>

            <x-button
                :title="__('app.add_slide')"
                href="{{ route('admin.slides.create', ['locale' => app()->getLocale()]) }}"
                icon='<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" /></svg>'
                class="shadow-md !px-4"
            />
        </div>

        <div class="w-full sm:w-2/3 sm:max-w-xl sm:mx-auto mb-6">
            <x-search-bar
                x-model="search"
                @input.debounce.500ms="loadSlides()"
                class="w-full"
            />
        </div>

        <div id="slidesContainer" class="min-h-[300px]">
            @include('admin.slides.partials.slides_table')
        </div>

    </div>



    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const alert = document.getElementById('success-alert');

                if (alert) {
                    setTimeout(() => {
                        alert.style.transition = 'opacity 0.5s ease-out';
                        alert.style.opacity = '0';

                        setTimeout(() => {
                            alert.remove();
                        }, 500);

                    }, 3000);
                }
            });

            function slidesFilter() {
                return {
                    search: '{{ request('search', '') }}',

                    loadSlides() {

                        const baseUrl = "{{ route('admin.slide', ['locale' => app()->getLocale()]) }}";
                        let params = new URLSearchParams();

                        if (this.search) {
                            params.append('search', this.search);
                        }

                        const currentPage = new URL(window.location.href).searchParams.get('page');

                        if (currentPage) {
                            params.append('page', currentPage);
                        }


                        const queryString = params.toString();
                        const finalUrl = baseUrl + (queryString ? '?' + queryString : '');

                        fetch(finalUrl, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                            .then(res => res.text())
                            .then(html => {
                                document.getElementById('slidesContainer').innerHTML = html;

                                this.setupPagination();
                            });
                    },

                    setupPagination() {
                        const links = document.querySelectorAll('#slidesContainer  .pagination a');

                        links.forEach(link => {
                            link.addEventListener('click', (e) => {
                                e.preventDefault();

                                const url = new URL(link.href);
                                const page = url.searchParams.get('page');

                                let newUrl = new URL(window.location.href);
                                if (page) newUrl.searchParams.set('page', page);
                                window.history.pushState({}, '', newUrl);

                                this.loadSlides();
                            });
                        });
                    }

                }
            }

        </script>

    @endpush


    <div id="deleteModal"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
        <div
            class="bg-secondary-bg rounded-xl shadow-2xl border border-border w-full max-w-md p-6 animate-fadeIn">

            <h2 class="text-2xl font-semibold text-primary-text mb-4">
                {{ __('app.confirm_delete') }}
            </h2>

            <p class="text-secondary-text mb-6 leading-relaxed">
                {{ app()->getLocale() === 'ar'
                    ? 'هل أنت متأكد من حذف الشريحة'
                    : 'Are you sure you want to delete slide' }}
                <span id="deleteSlideName" class="font-semibold text-primary-text"></span>؟
            </p>

            <div class="flex justify-end gap-3 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
                <button type="button" id="cancelDelete"
                        class="px-6 py-2 rounded-lg font-bold text-sm border-2 border-transparent
                           bg-gray-600/30 text-secondary-text transition-colors duration-200
                           hover:bg-element-bg hover:text-accent-yellow hover:border-accent-yellow">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </button>

                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-6 py-2 rounded-lg font-bold text-sm border-2 border-transparent
                               bg-error-red text-white transition-colors duration-200
                               hover:bg-element-bg hover:text-error-red hover:border-error-red">
                        {{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let deleteModal, deleteForm, deleteSlideName, cancelDelete;

            document.addEventListener('DOMContentLoaded', () => {
                deleteModal = document.getElementById('deleteModal');
                deleteForm = document.getElementById('deleteForm');
                deleteSlideName = document.getElementById('deleteSlideName');
                cancelDelete = document.getElementById('cancelDelete');

                cancelDelete.addEventListener('click', closeDeleteModal);
                deleteModal.addEventListener('click', (e) => {
                    if (e.target === deleteModal) closeDeleteModal();
                });
            });

            function openDeleteModal(url, slideName) {
                deleteForm.action = url;
                deleteSlideName.textContent = `"${slideName}"`;
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('animate-fadeIn');
                document.body.classList.add('overflow-hidden');
            }

            function closeDeleteModal() {
                deleteModal.classList.remove('animate-fadeIn');
                deleteModal.classList.add('animate-fadeOut');

                setTimeout(() => {
                    deleteModal.classList.add('hidden');
                    deleteModal.classList.remove('animate-fadeOut');
                    document.body.classList.remove('overflow-hidden');
                }, 250);
            }
        </script>

        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-8px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fadeOut {
                from {
                    opacity: 1;
                    transform: translateY(0);
                }
                to {
                    opacity: 0;
                    transform: translateY(-8px);
                }
            }

            .animate-fadeIn {
                animation: fadeIn 0.25s ease-out;
            }

            .animate-fadeOut {
                animation: fadeOut 0.25s ease-in;
            }
        </style>
    @endpush

@endsection
