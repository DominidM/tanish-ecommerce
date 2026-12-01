@php
    $delay = $delay ?? 0;
    $image = $product->imageUrl();
@endphp

<article class="product-card" data-reveal="up" style="--reveal-delay: {{ $delay }}ms">
    <a class="product-image" href="{{ route('storefront.product', $product->slug ?: $product->id) }}">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="product-image-placeholder">{{ mb_substr($product->name, 0, 1) }}</div>
        @endif

        @include('storefront.partials.stock-badge', ['product' => $product])
    </a>

    <div class="product-body">
        <h3 class="product-name">
            <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}">{{ $product->name }}</a>
        </h3>
        <div class="product-price">
            @include('storefront.partials.price', ['product' => $product])
        </div>
        <div class="product-action">
            <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}" class="btn-link">
                Ver producto &rarr;
            </a>
        </div>
    </div>
</article>
