@extends('layouts.storefront')

@php
    use Illuminate\Support\Str;

    $imageUrls = $product->images
        ->pluck('url')
        ->filter()
        ->values();

    if ($imageUrls->isEmpty() && $product->imageUrl()) {
        $imageUrls = collect([$product->imageUrl()]);
    }

    $mainImage = $imageUrls->first();

    $price = (float) $product->price;
    $compareAt = $product->compare_at_price !== null ? (float) $product->compare_at_price : null;
    $priceText = ((string) config('tanish.currency_symbol', 'S/')).' '.number_format($price, 2);

    $shortDescription = trim(strip_tags((string) $product->short_description));
    if ($shortDescription === '') {
        $shortDescription = Str::limit(trim(strip_tags((string) $product->description)), 220);
    }

    $description = $product->description ?: $product->short_description;
    $soldOut = ! $product->isInStock();

    $whatsappMessage = implode("\n", array_filter([
        'Hola, deseo comprar este producto de TANISH.',
        '',
        'Producto: '.$product->name,
        $product->sku ? 'SKU: '.$product->sku : null,
        'Precio: '.$priceText,
        'Enlace: '.route('storefront.product', $product->slug ?: $product->id),
        '',
        '¿Podrían confirmarme disponibilidad y coordinar el pedido?',
    ], fn ($line) => $line !== null));
@endphp

@section('title', $product->name.' — TANISH')
@section('meta_description', Str::limit($shortDescription ?: 'Compra '.$product->name.' en TANISH. Consulta disponibilidad y coordina por WhatsApp.', 160))
@section('body_class', 'woocommerce woocommerce-page single-product')

@section('content')
    <div class="tanish-container tanish-product-page">

        <nav class="woocommerce-breadcrumb" aria-label="Ruta">
            <a href="{{ route('storefront.home') }}">Inicio</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('storefront.catalog') }}">Tienda</a>
            @if ($product->category)
                <span class="breadcrumb-separator">/</span>
                <a href="{{ route('storefront.category', $product->category->slug) }}">{{ $product->category->name }}</a>
            @endif
            <span class="breadcrumb-separator">/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="tanish-product-grid product">

            <div class="tanish-product-gallery">
                <div class="woocommerce-product-gallery">
                    <div class="woocommerce-product-gallery__wrapper">
                        <div class="woocommerce-product-gallery__image">
                            @if ($mainImage)
                                <a href="{{ $mainImage }}" target="_blank" rel="noopener">
                                    <img id="tanish-product-main-image" src="{{ $mainImage }}" alt="{{ $product->name }}">
                                </a>
                            @else
                                <div class="product-image-placeholder product-image-placeholder--large">
                                    {{ mb_substr($product->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($imageUrls->count() > 1)
                        <ol class="flex-control-thumbs">
                            @foreach ($imageUrls as $image)
                                <li>
                                    <img src="{{ $image }}" alt="{{ $product->name }}"
                                        data-gallery-thumb="{{ $image }}"
                                        class="{{ $loop->first ? 'flex-active' : '' }}"
                                        loading="lazy">
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            <div class="tanish-product-summary summary entry-summary">
                <h1 class="product_title entry-title">{{ $product->name }}</h1>

                <p class="price">
                    @include('storefront.partials.price', ['product' => $product])
                </p>

                @if ($shortDescription !== '')
                    <div class="woocommerce-product-details__short-description">
                        <p>{{ $shortDescription }}</p>
                    </div>
                @endif

                @if ($product->manage_stock)
                    <p class="stock {{ $soldOut ? 'out-of-stock' : 'in-stock' }}">
                        @if ($soldOut)
                            Agotado
                        @elseif ($product->isLowStock())
                            Últimas unidades
                        @else
                            En stock
                        @endif
                    </p>
                @endif

                <form class="cart" method="POST" action="{{ route('quote.add', $product) }}">
                    @csrf
                    <div class="quantity">
                        <label class="screen-reader-text" for="quantity_{{ $product->id }}">Cantidad</label>
                        <input type="number" id="quantity_{{ $product->id }}" class="qty" name="quantity"
                            value="1" min="1"
                            @if ($product->manage_stock) max="{{ max(1, (int) $product->stock_quantity) }}" @endif
                            @disabled($soldOut)>
                    </div>
                    <button type="submit" class="single_add_to_cart_button button alt" @disabled($soldOut)>
                        {{ $soldOut ? 'Agotado' : 'Agregar al carrito' }}
                    </button>
                </form>

                <div class="tanish-whatsapp-wrapper">
                    <a href="https://wa.me/{{ config('tanish.whatsapp_number') }}?text={{ rawurlencode($whatsappMessage) }}"
                        class="button alt tanish-whatsapp-button" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="vertical-align:middle;margin-right:6px;margin-top:-2px;">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Comprar por WhatsApp
                    </a>
                </div>

                <div class="product_meta">
                    @if ($product->sku)
                        <span class="sku_wrapper">SKU: <span class="sku">{{ $product->sku }}</span></span>
                    @endif
                    @if ($product->category)
                        <span class="posted_in">
                            Categoría:
                            <a href="{{ route('storefront.category', $product->category->slug) }}">{{ $product->category->name }}</a>
                        </span>
                    @endif
                </div>
            </div>

        </div>

        @if ($description)
            <div class="woocommerce-tabs wc-tabs-wrapper">
                <ul class="tabs wc-tabs" role="tablist">
                    <li class="description_tab active" role="tab">
                        <a href="#tab-description">Descripción</a>
                    </li>
                    <li class="additional_information_tab" role="tab">
                        <a href="#tab-additional_information">Información adicional</a>
                    </li>
                </ul>

                <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content"
                    id="tab-description" style="display: block;">
                    <h2>Descripción</h2>
                    {!! $description !!}
                </div>

                <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--additional_information panel entry-content"
                    id="tab-additional_information" style="display: none;">
                    <h2>Información adicional</h2>
                    <table class="woocommerce-product-attributes shop_attributes">
                        <tbody>
                            <tr class="woocommerce-product-attributes-item">
                                <th class="woocommerce-product-attributes-item__label">SKU</th>
                                <td class="woocommerce-product-attributes-item__value">{{ $product->sku ?: '—' }}</td>
                            </tr>
                            <tr class="woocommerce-product-attributes-item">
                                <th class="woocommerce-product-attributes-item__label">Categoría</th>
                                <td class="woocommerce-product-attributes-item__value">{{ $product->category?->name ?? '—' }}</td>
                            </tr>
                            <tr class="woocommerce-product-attributes-item">
                                <th class="woocommerce-product-attributes-item__label">Peso</th>
                                <td class="woocommerce-product-attributes-item__value">{{ $product->weight ? $product->weight.' kg' : '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <section class="related products">
                <h2>Productos relacionados</h2>
                <ul class="products columns-4">
                    @foreach ($related as $relatedProduct)
                        @include('storefront.partials.product-loop-item', ['product' => $relatedProduct])
                    @endforeach
                </ul>
            </section>
        @endif

    </div>
@endsection
