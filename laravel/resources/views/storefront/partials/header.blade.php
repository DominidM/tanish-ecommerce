@php($currentUser = auth()->user())

<header class="site-header" role="banner">
    <div class="header-top">
        <div class="tanish-container header-top-inner">

            <a class="brand" href="{{ route('storefront.home') }}">
                <img src="https://res.cloudinary.com/dp1vgjhsq/image/upload/w_400,q_auto,f_auto/v1789516962/logo-tanish_ekdvpd.png"
                    alt="TANISH" class="brand-logo" width="156" height="52" fetchpriority="high" decoding="async">
            </a>

            <div class="header-search">
                <form class="header-search-form" role="search" method="get" action="{{ route('storefront.catalog') }}">
                    <input type="search" name="q" placeholder="Buscar productos..." value="{{ request('q') }}" aria-label="Buscar productos">
                    <button type="submit" aria-label="Buscar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="header-actions">
                <button class="header-cart-btn" id="cart-toggle">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <span class="cart-count" id="cart-count">{{ $quoteCount ?? 0 }}</span>
                    <span class="screen-reader-text">Productos en el carrito</span>
                </button>

                @if ($currentUser)
                    @if ($currentUser->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_ALMACEN, \App\Models\User::ROLE_VENTAS))
                        <a class="btn btn-primary" href="{{ url('/admin') }}">Panel</a>
                    @endif

                    <a class="header-logout" href="#"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Salir
                    </a>

                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="tanish-hidden-form">
                        @csrf
                    </form>
                @else
                    <a class="btn btn-secondary" href="{{ route('acceso') }}">Iniciar sesión</a>
                @endif
            </div>

        </div>
    </div>

    @include('storefront.partials.navbar')
</header>

@include('storefront.partials.cart-drawer')
