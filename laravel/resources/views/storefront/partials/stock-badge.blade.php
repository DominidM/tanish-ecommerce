@if ($product->isInStock())
    @if ($product->manage_stock && $product->isLowStock())
        <span class="stock-badge stock-badge--low">Stock bajo</span>
    @else
        <span class="stock-badge">Disponible</span>
    @endif
@else
    <span class="stock-badge stock-badge--out">Agotado</span>
@endif
