<script src="{{ asset('js/storefront.js') }}" defer></script>
<script src="{{ asset('js/tanish-public.js') }}" defer></script>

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
