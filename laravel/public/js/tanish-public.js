/**
 * Ajustes del front Laravel sobre el tema TANISH.
 */
(function () {
    'use strict';

    function onReady(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    onReady(function () {
        /* Toast de confirmación */
        var toast = document.getElementById('tanish-toast');
        if (toast) {
            var dismiss = function () {
                toast.classList.add('tanish-toast--hide');
                setTimeout(function () {
                    toast.remove();
                }, 400);
            };

            var close = toast.querySelector('.tanish-toast-close');
            if (close) {
                close.addEventListener('click', dismiss);
            }

            setTimeout(dismiss, 6000);
        }

        /* Deshabilitar el botón al enviar formularios de contacto/reclamo */
        document.querySelectorAll('form.contacto-form').forEach(function (form) {
            form.addEventListener('submit', function () {
                var button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.textContent = 'Enviando...';
                }
            });
        });

        /* Galería del producto */
        var mainImage = document.getElementById('tanish-product-main-image');
        var thumbs = document.querySelectorAll('[data-gallery-thumb]');

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function (event) {
                event.preventDefault();

                if (mainImage) {
                    mainImage.src = thumb.getAttribute('data-gallery-thumb');
                }

                thumbs.forEach(function (item) {
                    item.classList.remove('flex-active');
                });
                thumb.classList.add('flex-active');
            });
        });

        /* Tabs del producto */
        var tabLinks = document.querySelectorAll('.wc-tabs a');
        tabLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();

                var target = link.getAttribute('href');
                var item = link.parentElement;

                document.querySelectorAll('.wc-tabs li').forEach(function (li) {
                    li.classList.remove('active');
                });
                item.classList.add('active');

                document.querySelectorAll('.woocommerce-Tabs-panel').forEach(function (panel) {
                    panel.style.display = 'none';
                });

                var panel = document.querySelector(target);
                if (panel) {
                    panel.style.display = 'block';
                }
            });
        });

        /* Altura real del header en la página de acceso */
        if (document.querySelector('.page-main--acceso')) {
            var updateHeaderHeight = function () {
                var header = document.querySelector('.site-header');
                var height = header ? header.offsetHeight : 0;
                document.documentElement.style.setProperty('--t-header-h', height + 'px');
            };

            updateHeaderHeight();
            window.addEventListener('resize', updateHeaderHeight);
            window.addEventListener('load', updateHeaderHeight);
        }

        /* Abrir el carrito cuando se llega con ?cart=open */
        var params = new URLSearchParams(window.location.search);
        if (params.get('cart') === 'open') {
            var cartToggle = document.getElementById('cart-toggle');
            if (cartToggle) {
                cartToggle.click();
            }
        }
    });
})();
