<nav class="header-nav" id="header-nav" aria-label="Navegación principal">
    <div class="tanish-container header-nav-inner">
        <button class="nav-toggle" id="nav-toggle" type="button"
            aria-expanded="false" aria-controls="header-nav-menu">
            <span class="nav-toggle-bars" aria-hidden="true"><span></span><span></span><span></span></span>
            <span class="nav-toggle-text">Menú</span>
        </button>

        <ul class="menu" id="header-nav-menu">
            <li class="{{ request()->routeIs('storefront.home') ? 'current-menu-item current_page_item' : '' }}">
                <a href="{{ route('storefront.home') }}">Inicio</a>
            </li>
            <li class="{{ request()->routeIs('storefront.catalog', 'storefront.category', 'storefront.product') ? 'current-menu-item current_page_item' : '' }}">
                <a href="{{ route('storefront.catalog') }}">Tienda</a>
            </li>
            <li class="{{ request()->routeIs('nosotros') ? 'current-menu-item current_page_item' : '' }}">
                <a href="{{ route('nosotros') }}">Nosotros</a>
            </li>
            <li class="{{ request()->routeIs('contacto') ? 'current-menu-item current_page_item' : '' }}">
                <a href="{{ route('contacto') }}">Contacto</a>
            </li>
        </ul>
        <span class="nav-underline"></span>
    </div>
</nav>
