<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'TANISH — Útiles escolares y de oficina')</title>
<meta name="description" content="@yield('meta_description', 'TANISH: útiles escolares y de oficina. Consulta precios, disponibilidad y coordina tu pedido por WhatsApp.')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="TANISH">
<meta property="og:title" content="@yield('title', 'TANISH')">
<meta property="og:description" content="@yield('meta_description', 'Útiles escolares y de oficina.')">
<meta property="og:url" content="{{ url()->current() }}">

<link rel="preload" as="image" href="https://res.cloudinary.com/dp1vgjhsq/image/upload/w_400,q_auto,f_auto/v1789516962/logo-tanish_ekdvpd.png" fetchpriority="high">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

@php
    $versionedAsset = static function (string $path): string {
        $fullPath = public_path($path);
        $version = is_file($fullPath) ? filemtime($fullPath) : '1';

        return asset($path).'?v='.$version;
    };
@endphp

<link rel="stylesheet" href="{{ $versionedAsset('css/woocommerce/woocommerce-layout.css') }}">
<link rel="stylesheet" href="{{ $versionedAsset('css/woocommerce/woocommerce.css') }}">
<link rel="stylesheet" href="{{ $versionedAsset('css/woocommerce/woocommerce-smallscreen.css') }}" media="only screen and (max-width: 768px)">
<link rel="stylesheet" href="{{ $versionedAsset('css/tanish-storefront.css') }}">
<link rel="stylesheet" href="{{ $versionedAsset('css/tanish-public-extra.css') }}">

@stack('head')
@stack('styles')
