@php
    $scriptVersion = static function (string $path): string {
        $fullPath = public_path($path);
        $version = is_file($fullPath) ? filemtime($fullPath) : '1';

        return asset($path).'?v='.$version;
    };
@endphp

<script src="{{ $scriptVersion('js/storefront.js') }}" defer></script>
<script src="{{ $scriptVersion('js/tanish-public.js') }}" defer></script>

@if (session('open_cart'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var cartToggle = document.getElementById('cart-toggle');
            if (cartToggle) {
                cartToggle.click();
            }
        });
    </script>
@endif

@stack('scripts')
