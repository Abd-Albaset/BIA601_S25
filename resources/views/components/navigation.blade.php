<nav class="bg-secondary-bg">
    <ul class="flex items-center font-semibold text-sm text-primary-text">


        <x-nav-link
            :href="route('products.index', ['locale' => app()->getLocale()])"
            :active="request()->routeIs('products.*')">
            {{ __('app.products') }}
        </x-nav-link>

        @guest
            <x-nav-link
                :href="route('userLogin', ['locale' => app()->getLocale()])"
                :active="request()->routeIs('userLogin')">
                {{ __('app.userLogin') ?? 'Login' }}
            </x-nav-link>
        @endguest
        @auth
            <x-nav-link
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                href="#">
                {{ __('app.logout') ?? 'Logout' }}
            </x-nav-link>
            <form id="logout-form" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" method="POST" style="display: none;">
                @csrf
            </form>
        @endauth
    </ul>
</nav>
