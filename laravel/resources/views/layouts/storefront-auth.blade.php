<!doctype html>
<html lang="es">
<head>
    @include('storefront.partials.head')
</head>
<body class="@yield('body_class')">
    @include('storefront.partials.header')

    @yield('content')

    @include('storefront.partials.toast')
    @include('storefront.partials.scripts')
</body>
</html>
