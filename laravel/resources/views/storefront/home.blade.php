@extends('layouts.storefront')

@section('title', 'TANISH — Útiles escolares y de oficina')
@section('meta_description', 'Productos de calidad a precios accesibles. Consulta nuestro catálogo, precios y disponibilidad. Atención directa por WhatsApp.')

@php($heroImage = 'https://res.cloudinary.com/dp1vgjhsq/image/upload/w_1600,q_auto,f_auto/v1790031238/banner-hero_qyfjoh.png')

@push('head')
    <link rel="preload" as="image" href="{{ $heroImage }}" fetchpriority="high">
@endpush

@section('content')
    <main>

        {{-- HERO --}}
        <section class="tanish-hero" aria-label="Banner principal">
            <div class="tanish-hero-bg" style="background-image: url('{{ $heroImage }}');"></div>
            <div class="tanish-hero-overlay"></div>
            <div class="tanish-container">
                <div class="tanish-hero-inner">
                    <h1 class="tanish-hero-title">TANISH</h1>
                    <p class="tanish-hero-desc">Productos de calidad a precios accesibles. Consulta nuestro catálogo, precios y disponibilidad. Atención directa por WhatsApp para coordinar tu pedido con transparencia y rapidez.</p>
                    <div class="tanish-hero-actions">
                        <a href="{{ route('storefront.catalog') }}" class="btn btn-outline-white">Ver catálogo</a>
                        <a href="{{ route('nosotros') }}" class="btn btn-outline-white">Ver nuestra historia</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- CATEGORÍAS --}}
        <section class="home-section home-section--categories">
            <div class="tanish-container">
                <div class="section-header" data-reveal="up">
                    <div>
                        <div class="section-eyebrow">Catálogo</div>
                        <h2 class="section-title">Compra por categoría</h2>
                        <p class="section-description">Encuentra rápidamente lo que necesitas.</p>
                    </div>
                </div>
                <div class="category-grid">
                    @foreach ($categories->take(4) as $category)
                        @include('storefront.partials.category-card', [
                            'category' => $category,
                            'delay' => $loop->index * 80,
                            'eager' => $loop->index < 2,
                        ])
                    @endforeach
                </div>
            </div>
        </section>

        {{-- PRODUCTOS --}}
        <section class="home-section home-section--products">
            <div class="tanish-container">
                <div class="section-header" data-reveal="up">
                    <div>
                        <div class="section-eyebrow">Productos</div>
                        <h2 class="section-title">Productos disponibles</h2>
                        <p class="section-description">Stock actualizado directamente desde nuestro catálogo.</p>
                    </div>
                    <a href="{{ route('storefront.catalog') }}" class="btn btn-secondary">
                        Ver catálogo
                    </a>
                </div>
                <div class="tanish-products">
                    @forelse ($products as $product)
                        @include('storefront.partials.product-card', [
                            'product' => $product,
                            'delay' => $loop->index * 70,
                        ])
                    @empty
                        <p class="woocommerce-info">No hay productos disponibles por el momento.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- PROMO BANNER --}}
        <section class="tanish-promo-banner" aria-label="Banner promocional">
            <img src="https://res.cloudinary.com/dp1vgjhsq/image/upload/w_1200,q_auto,f_auto/v1790031601/banner-promo-02_pxrful.png"
                alt="TANISH" class="tanish-promo-banner-img" loading="lazy" decoding="async" width="1200" height="auto">
        </section>

        {{-- BENEFICIOS --}}
        @include('storefront.partials.benefits')

        {{-- CTA WHATSAPP --}}
        <section class="home-section home-section--cta">
            <div class="tanish-container">
                <div class="whatsapp-cta" data-reveal="up">
                    <div>
                        <h2>¿Necesitas ayuda con tu pedido?</h2>
                        <p>Consulta disponibilidad directamente con nosotros.</p>
                    </div>
                    <div class="whatsapp-cta-actions">
                        <a href="{{ route('storefront.catalog') }}" class="btn btn-outline-white">Ver nuestro catálogo</a>
                        <a href="https://wa.me/{{ config('tanish.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark">
                            Hablar por WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
