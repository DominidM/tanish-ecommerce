@php($image = $product->imageUrl())
@php($inStock = $product->isInStock())

<li class="product type-product status-publish {{ $inStock ? 'instock' : 'outofstock' }} product-type-simple {{ $loop->first ? 'first' : '' }} {{ $loop->last ? 'last' : '' }}">
    <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}"
        class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $product->name }}"
                class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" loading="lazy" decoding="async">
        @else
            <div class="product-image-placeholder">{{ mb_substr($product->name, 0, 1) }}</div>
        @endif

        <h2 class="woocommerce-loop-product__title">{{ $product->name }}</h2>

        <span class="price">
            @include('storefront.partials.price', ['product' => $product])
        </span>
    </a>

    @if ($inStock)
        <form method="POST" action="{{ route('quote.add', $product) }}" class="tanish-loop-cart-form">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="button product_type_simple add_to_cart_button">Agregar al carrito</button>
        </form>
    @else
        <button type="button" class="button disabled" disabled>Agotado</button>
    @endif
</li>
