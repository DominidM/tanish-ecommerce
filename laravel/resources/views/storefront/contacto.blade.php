@extends('layouts.storefront')

@section('title', 'Contacto — TANISH')
@section('meta_description', 'Estamos aquí para ayudarte. Escríbenos por WhatsApp o completa el formulario.')

@section('content')
    <main class="page-main">

        @include('storefront.partials.page-hero', [
            'pageTitle' => 'Contacto',
            'pageSubtitle' => 'Estamos aquí para ayudarte. Escríbenos por WhatsApp o completa el formulario.',
            'bannerUrl' => null,
        ])

        <section class="contacto-section">
            <div class="tanish-container">
                <div class="contacto-grid">

                    <div class="contacto-info">
                        <h2 class="contacto-title">Escríbenos</h2>
                        <p class="contacto-text">
                            Completa el formulario y nos pondremos en contacto contigo lo antes posible. También puedes escribirnos directamente por WhatsApp.
                        </p>

                        <div class="contacto-detail">
                            <div class="contacto-detail-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <div class="contacto-detail-label">Teléfono</div>
                                <div class="contacto-detail-value">{{ config('tanish.contact_phone') }}</div>
                            </div>
                        </div>

                        <div class="contacto-detail">
                            <div class="contacto-detail-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <div class="contacto-detail-label">Correo</div>
                                <div class="contacto-detail-value">{{ config('tanish.contact_email') }}</div>
                            </div>
                        </div>

                        <div class="contacto-detail">
                            <div class="contacto-detail-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div class="contacto-detail-label">Horario</div>
                                <div class="contacto-detail-value">{{ config('tanish.contact_hours') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="contacto-form-wrap">
                        @if ($errors->any())
                            <div class="contacto-errors">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form class="contacto-form" method="POST" action="{{ route('contacto.store') }}">
                            @csrf

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="nombres">Nombres *</label>
                                    <input type="text" id="nombres" name="nombres" required placeholder="Tus nombres" value="{{ old('nombres') }}">
                                </div>
                                <div class="contacto-field">
                                    <label for="apellidos">Apellidos *</label>
                                    <input type="text" id="apellidos" name="apellidos" required placeholder="Tus apellidos" value="{{ old('apellidos') }}">
                                </div>
                            </div>

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="telefono">Teléfono</label>
                                    <input type="tel" id="telefono" name="telefono" placeholder="+51 999 999 999" value="{{ old('telefono') }}">
                                </div>
                                <div class="contacto-field">
                                    <label for="correo">Correo electrónico *</label>
                                    <input type="email" id="correo" name="correo" required placeholder="correo@ejemplo.com" value="{{ old('correo') }}">
                                </div>
                            </div>

                            <div class="contacto-field">
                                <label for="tipo">Tipo de consulta *</label>
                                <select id="tipo" name="tipo" required>
                                    <option value="">Selecciona una opción</option>
                                    <option value="Consulta general" @selected(old('tipo') === 'Consulta general')>Consulta general</option>
                                    <option value="Pedido" @selected(old('tipo') === 'Pedido')>Pedido</option>
                                    <option value="Disponibilidad" @selected(old('tipo') === 'Disponibilidad')>Disponibilidad</option>
                                    <option value="Precios" @selected(old('tipo') === 'Precios')>Precios</option>
                                    <option value="Otro" @selected(old('tipo') === 'Otro')>Otro</option>
                                </select>
                            </div>

                            <div class="contacto-field">
                                <label for="descripcion">Descripción *</label>
                                <textarea id="descripcion" name="descripcion" rows="5" required placeholder="Cuéntanos en qué podemos ayudarte...">{{ old('descripcion') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary contacto-submit">
                                Enviar mensaje
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </main>
@endsection
