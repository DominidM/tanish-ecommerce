@php
    $image = $category->imageUrl();
    $delay = $delay ?? 0;
    $eager = $eager ?? false;
@endphp

<a href="{{ route('storefront.category', $category->slug) }}" class="category-card" data-reveal="up" style="--reveal-delay: {{ $delay }}ms">
    <div class="category-image">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $category->name }}" class="category-img" loading="{{ $eager ? 'eager' : 'lazy' }}">
        @else
            <div class="category-placeholder">
                <span>{{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}</span>
            </div>
        @endif
    </div>
    <div class="category-text">
        <div class="category-name">{{ $category->name }}</div>
        <div class="category-count">{{ $category->products_count }} productos</div>
    </div>
</a>
