@php
    $price = (float) $product->price;
    $compareAt = $product->compare_at_price !== null ? (float) $product->compare_at_price : null;
    $symbol = (string) config('tanish.currency_symbol', 'S/');
@endphp

@if ($compareAt !== null && $compareAt > $price)
    <del aria-hidden="true"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">{{ $symbol }}</span>&nbsp;{{ number_format($compareAt, 2) }}</bdi></span></del>
    <ins aria-hidden="true"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">{{ $symbol }}</span>&nbsp;{{ number_format($price, 2) }}</bdi></span></ins>
@else
    <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">{{ $symbol }}</span>&nbsp;{{ number_format($price, 2) }}</bdi></span>
@endif
