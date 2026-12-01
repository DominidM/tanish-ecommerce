@extends('layouts.storefront')

@php
    $tanishCategories = \App\Models\Category::query()
        ->active()
        ->withCount('products')
        ->orderBy('name')
        ->limit(6)
        ->get();

    $tanishWhatsapp = preg_replace('/\D/', '', (string) config('tanish.whatsapp_number', ''));
    $tanishWhatsappUrl = $tanishWhatsapp
        ? 'https://wa.me/'.$tanishWhatsapp.'?text='.rawurlencode('Hola, estaba buscando un producto en la web de TANISH y no lo encuentro.')
        : '';
@endphp

@section('title', 'Página no encontrada — TANISH')
@section('meta_description', 'El enlace puede estar roto o el producto ya no está disponible. Busca en el catálogo de TANISH.')
@section('body_class', 'error404')

@section('content')
    <main id="main" class="page-main tanish-404" role="main">

        <section class="tanish-404-hero">
            <div class="tanish-container">
                <div class="tanish-404-inner">

                    <div class="tanish-404-code" aria-hidden="true">404</div>

                    <div class="section-eyebrow">Página no encontrada</div>

                    <h1 class="section-title">No encontramos lo que buscabas</h1>

                    <p class="section-description">
                        El enlace puede estar roto o el producto ya no estar disponible.
                        Busca en el catálogo o vuelve al inicio: seguro encuentras lo que necesitas.
                    </p>

                    <form role="search" method="get" class="tanish-404-search" action="{{ route('storefront.catalog') }}">
                        <label class="screen-reader-text" for="tanish-404-search-input">Buscar productos</label>
                        <input type="search" id="tanish-404-search-input" name="q" placeholder="Buscar productos..." value="{{ request('q') }}">
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </form>

                    <div class="tanish-404-actions">
                        <a class="btn btn-primary" href="{{ route('storefront.home') }}">Volver al inicio</a>
                        <a class="btn btn-secondary" href="{{ route('storefront.catalog') }}">Ver catálogo</a>
                        @if ($tanishWhatsappUrl)
                            <a class="btn btn-secondary" href="{{ $tanishWhatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                Consultar por WhatsApp
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </section>

        @if ($tanishCategories->isNotEmpty())
            <section class="home-section home-section--categories tanish-404-categories">
                <div class="tanish-container">
                    <div class="section-header">
                        <div>
                            <div class="section-eyebrow">Explora</div>
                            <h2 class="section-title">Compra por categoría</h2>
                            <p class="section-description">Estas son las categorías disponibles en TANISH.</p>
                        </div>
                    </div>

                    <div class="category-grid">
                        @foreach ($tanishCategories as $category)
                            @include('storefront.partials.category-card', [
                                'category' => $category,
                                'delay' => $loop->index * 60,
                                'eager' => false,
                            ])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>
@endsection
