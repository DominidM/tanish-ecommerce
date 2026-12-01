@extends('layouts.storefront')

@section('title', 'Nosotros — TANISH')
@section('meta_description', 'Conoce más sobre TANISH, nuestra misión, visión y valores.')

@section('content')
    <main class="page-main">

        @include('storefront.partials.page-hero', [
            'pageTitle' => 'Nosotros',
            'pageSubtitle' => 'Conoce más sobre TANISH, nuestra misión, visión y valores.',
            'bannerUrl' => asset('images/storefront/banner-nosotros.jpg'),
        ])

        <section class="nosotros-section">
            <div class="tanish-container">
                <div class="nosotros-grid">
                    <div class="nosotros-content">
                        <h2 class="nosotros-title">Nosotros</h2>
                        <p class="nosotros-text">
                            En <strong>TANISH S.A.C.</strong> creemos que tener los útiles correctos hace la diferencia, ya sea para el colegio, la universidad, la oficina o tus manualidades.
                        </p>
                        <p class="nosotros-text">
                            Ofrecemos cuadernos, lápices, lapiceros, papel crepé y mucho más, de marcas confiables y a precios accesibles. Revisa nuestro catálogo online y coordina tu pedido directamente por WhatsApp: te atendemos de forma rápida, clara y personalizada.
                        </p>
                    </div>

                    <div class="nosotros-image">
                        <img src="{{ asset('images/storefront/nosotros.jpg') }}" alt="TANISH" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <section class="nosotros-section">
            <div class="tanish-container">
                <div class="nosotros-content">
                    <h2 class="nosotros-title">Quiénes Somos</h2>
                    <p class="nosotros-text">
                        Somos una tienda especializada en útiles escolares y de oficina. Trabajamos con stock actualizado, así que lo que ves en la tienda está disponible para coordinar su entrega inmediata.
                    </p>

                    <div class="nosotros-mv-row">
                        <div class="nosotros-mv-card">
                            <h3 class="nosotros-subtitle">Misión</h3>
                            <p class="nosotros-text">Facilitar a estudiantes, familias y empresas el acceso a útiles de calidad a precios justos, con una atención cercana y pedidos fáciles de coordinar.</p>
                        </div>
                        <div class="nosotros-mv-card">
                            <h3 class="nosotros-subtitle">Visión</h3>
                            <p class="nosotros-text">Ser la tienda de útiles de confianza en el Perú, reconocida por su variedad, su stock siempre disponible y su atención personalizada.</p>
                        </div>
                        <div class="nosotros-mv-card">
                            <h3 class="nosotros-subtitle">Valores</h3>
                            <ul class="nosotros-list">
                                <li>Calidad</li>
                                <li>Transparencia</li>
                                <li>Atención personalizada</li>
                                <li>Compromiso con el cliente</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="nosotros-section">
            <div class="tanish-container">
                <div class="nosotros-grid nosotros-grid--reverse">
                    <div class="nosotros-content">
                        <h2 class="nosotros-title">Nuestra Historia</h2>
                        <p class="nosotros-text">
                            Nacimos con una idea simple: que comprar útiles sea fácil, rápido y sin sorpresas. Por eso armamos un catálogo online con stock real y una atención directa por WhatsApp.
                        </p>
                        <p class="nosotros-text">
                            Hoy seguimos creciendo con la misma dedicación del primer día, coordinando cada pedido con transparencia para que tengas todo listo a tiempo, sea inicio de clases o un proyecto de último minuto.
                        </p>
                    </div>

                    <div class="nosotros-image">
                        <img src="{{ asset('images/storefront/historia.jpg') }}" alt="Nuestra historia" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        @include('storefront.partials.benefits')

    </main>
@endsection
