<!doctype html>
<html lang="es">
<head>
    @include('storefront.partials.head')
</head>
<body class="@yield('body_class')">
    @include('storefront.partials.header')

    @yield('content')

    <footer class="site-footer">
        <div class="tanish-footer-wrap">
            <div class="tanish-container">
                @include('storefront.partials.footer-main')
            </div>

            @include('storefront.partials.footer-sub')
        </div>
    </footer>

    @include('storefront.partials.whatsapp-dock')
    @include('storefront.partials.toast')
    @include('storefront.partials.scripts')
</body>
</html>
