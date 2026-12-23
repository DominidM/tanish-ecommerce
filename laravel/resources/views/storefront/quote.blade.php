@extends('layouts.storefront')

@section('title', 'Carrito — TANISH')
@section('meta_description', 'Revisa los productos de tu carrito y coordina tu pedido por WhatsApp.')
@section('body_class', 'woocommerce woocommerce-page woocommerce-cart')

@section('content')
    <main class="page-main">
        @include('storefront.partials.page-hero', [
            'pageTitle' => 'Carrito',
            'pageSubtitle' => 'Revisa los productos y coordina tu pedido por WhatsApp.',
            'bannerUrl' => null,
        ])

        <div class="tanish-container">
            <div class="woocommerce">

                @if (($quoteItems ?? collect())->isEmpty())
                    <p class="cart-empty woocommerce-info">Tu carrito está vacío.</p>
                    <p class="return-to-shop">
                        <a class="button wc-backward" href="{{ route('storefront.catalog') }}">Volver a la tienda</a>
                    </p>
                @else
                    <div class="woocommerce-cart">
                        <div class="woocommerce-cart-form">
                            <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents">
                                <thead>
                                    <tr>
                                        <th class="product-remove">&nbsp;</th>
                                        <th class="product-thumbnail">&nbsp;</th>
                                        <th class="product-name">Producto</th>
                                        <th class="product-price">Precio</th>
                                        <th class="product-quantity">Cantidad</th>
                                        <th class="product-subtotal">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quoteItems as $item)
                                        @php($product = $item['product'])
                                        <tr class="woocommerce-cart-form__cart-item cart_item">
                                            <td class="product-remove">
                                                <form method="POST" action="{{ route('quote.remove', $product) }}" class="tanish-cart-remove-form">
                                                    @csrf
                                                    <button type="submit" class="remove" aria-label="Quitar {{ $product->name }}">&times;</button>
                                                </form>
                                            </td>
                                            <td class="product-thumbnail">
                                                <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}">
                                                    @if ($product->imageUrl())
                                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                                    @else
                                                        <span class="cart-item-placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
                                                    @endif
                                                </a>
                                            </td>
                                            <td class="product-name" data-title="Producto">
                                                <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}">{{ $product->name }}</a>
                                            </td>
                                            <td class="product-price" data-title="Precio">
                                                {{ config('tanish.currency_symbol', 'S/') }} {{ number_format((float) $product->price, 2) }}
                                            </td>
                                            <td class="product-quantity" data-title="Cantidad">
                                                <form method="POST" action="{{ route('quote.update', $product) }}" class="tanish-cart-qty-form">
                                                    @csrf
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                                        class="qty" aria-label="Cantidad de {{ $product->name }}">
                                                    <button type="submit" class="button">Actualizar</button>
                                                </form>
                                            </td>
                                            <td class="product-subtotal" data-title="Subtotal">
                                                {{ config('tanish.currency_symbol', 'S/') }} {{ number_format((float) $item['subtotal'], 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="cart-collaterals">
                            <div class="cart_totals">
                                <h2>Totales del carrito</h2>

                                <table class="shop_table shop_table_responsive">
                                    <tbody>
                                        <tr class="cart-subtotal">
                                            <th>Subtotal</th>
                                            <td>{{ config('tanish.currency_symbol', 'S/') }} {{ number_format((float) ($quoteTotal ?? 0), 2) }}</td>
                                        </tr>
                                        <tr class="order-total">
                                            <th>Total</th>
                                            <td><strong>{{ config('tanish.currency_symbol', 'S/') }} {{ number_format((float) ($quoteTotal ?? 0), 2) }}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <p class="tanish-cart-note">El pago y la entrega se coordinan por WhatsApp.</p>

                                <div class="wc-proceed-to-checkout">
                                    <a href="{{ route('quote.whatsapp') }}" class="checkout-button button alt wc-forward">
                                        Finalizar pedido por WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>

                        <p class="return-to-shop">
                            <a class="button wc-backward" href="{{ route('storefront.catalog') }}">Seguir comprando</a>
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </main>
@endsection
