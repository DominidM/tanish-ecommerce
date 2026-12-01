<div class="cart-overlay" id="cart-overlay"></div>
<aside class="cart-sidebar" id="cart-sidebar">
    <div class="cart-sidebar-header">
        <h3>Carrito</h3>
        <button class="cart-close" id="cart-close" aria-label="Cerrar carrito">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <div id="cart-drawer-content">
        <div class="cart-sidebar-body" id="cart-body">
            @if (($quoteItems ?? collect())->isEmpty())
                <div class="cart-empty">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <p>Tu carrito está vacío</p>
                </div>
            @else
                <div class="cart-items">
                    @foreach ($quoteItems as $item)
                        @php($product = $item['product'])
                        <div class="cart-item">
                            <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}" class="cart-item-img">
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                @else
                                    <span class="cart-item-placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
                                @endif
                            </a>
                            <div class="cart-item-info">
                                <a href="{{ route('storefront.product', $product->slug ?: $product->id) }}" class="cart-item-name">{{ $product->name }}</a>
                                <div class="cart-item-qty">Cant: {{ $item['quantity'] }}</div>
                                <div class="cart-item-price">
                                    {{ config('tanish.currency_symbol', 'S/') }} {{ number_format((float) $product->price, 2) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if (($quoteCount ?? 0) > 0)
            <div class="cart-sidebar-footer">
                <div class="cart-total">
                    <span>Total</span>
                    <span>{{ config('tanish.currency_symbol', 'S/') }} {{ number_format($quoteTotal ?? 0, 2) }}</span>
                </div>
                <a href="{{ route('quote.show') }}" class="btn btn-primary cart-checkout-btn">Ver carrito</a>
            </div>
        @endif
    </div>
</aside>
