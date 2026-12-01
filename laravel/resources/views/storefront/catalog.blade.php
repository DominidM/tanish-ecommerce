@extends('layouts.storefront')

@php
    $pageTitle = $categoryModel?->name ?? 'Tienda';
    $pageSubtitle = $categoryModel?->description
        ?: 'Cuadernos, lápices, lapiceros, papel crepé y mucho más. Precios actualizados y stock disponible.';

    if ($search !== '') {
        $pageTitle = 'Tienda';
        $pageSubtitle = 'Resultados para «'.$search.'»';
    }
@endphp

@section('title', $pageTitle.' — TANISH')
@section('meta_description', 'Catálogo TANISH de útiles escolares y de oficina. Consulta precios y disponibilidad.')
@section('body_class', 'woocommerce woocommerce-page archive-product')

@section('content')
    <main id="main" class="site-main tanish-shop-main" role="main">

        @include('storefront.partials.page-hero', [
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
            'bannerUrl' => null,
        ])

        <div class="tanish-container">
            <div class="tanish-shop-layout">

                <aside class="shop-sidebar" aria-label="Filtros del catálogo">
                    <div class="widget">
                        <h2 class="widget-title">Categorías</h2>
                        <ul class="shop-category-list">
                            @foreach ($categories as $item)
                                <li class="{{ $category === $item->id ? 'is-active' : '' }}">
                                    <a href="{{ route('storefront.category', $item->slug) }}">{{ $item->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>

                <div class="shop-content">
                    @if ($search !== '')
                        <p class="shop-search-summary">
                            {{ $products->total() }} {{ $products->total() === 1 ? 'resultado' : 'resultados' }} para «{{ $search }}»
                        </p>
                    @endif

                    @if ($products->isEmpty())
                        <p class="woocommerce-info">No se encontraron productos.</p>
                        <p class="return-to-shop">
                            <a class="button wc-backward" href="{{ route('storefront.catalog') }}">Volver a la tienda</a>
                        </p>
                    @else
                        <ul class="products columns-4">
                            @foreach ($products as $product)
                                @include('storefront.partials.product-loop-item', ['product' => $product])
                            @endforeach
                        </ul>

                        @include('storefront.partials.pagination', ['paginator' => $products])
                    @endif
                </div>

            </div>
        </div>

    </main>
@endsection
