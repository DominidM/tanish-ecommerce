@extends('layouts.storefront')

@section('title', 'Libro de Reclamaciones — TANISH')
@section('meta_description', 'Registra tu reclamo o queja en el Libro de Reclamaciones virtual de TANISH.')

@section('content')
    <main class="page-main">

        @include('storefront.partials.page-hero', [
            'pageTitle' => 'Libro de Reclamaciones',
            'pageSubtitle' => '',
            'bannerUrl' => null,
        ])

        <section class="contacto-section">
            <div class="tanish-container">
                <div class="contacto-grid">

                    <div class="contacto-info">
                        <h2 class="contacto-title">Libro de Reclamaciones</h2>
                        <p class="contacto-text">
                            Registra aquí tu reclamo o queja. Recibirás un correo con tu número de
                            referencia y te responderemos dentro de los plazos de ley.
                        </p>

                        <div class="reclamo-note">
                            <strong>¿Reclamo o queja?</strong>
                            <ul>
                                <li><strong>Reclamo:</strong> disconformidad con un producto o servicio (no conforme, defectuoso, etc.).</li>
                                <li><strong>Queja:</strong> molestia o malestar respecto de la atención recibida.</li>
                            </ul>
                        </div>

                        <div class="contacto-detail">
                            <div class="contacto-detail-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </div>
                            <div>
                                <div class="contacto-detail-label">Plazo de respuesta</div>
                                <div class="contacto-detail-value">Máximo 15 días hábiles</div>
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
                    </div>

                    <div class="contacto-form-wrap">
                        @if ($errors->any())
                            <div class="contacto-errors">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form class="contacto-form" method="POST" action="{{ route('reclamaciones.store') }}">
                            @csrf

                            <h3 class="reclamo-section-title">1. Datos del consumidor</h3>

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
                                    <label for="doc_tipo">Tipo de documento *</label>
                                    <select id="doc_tipo" name="doc_tipo" required>
                                        <option value="DNI" @selected(old('doc_tipo', 'DNI') === 'DNI')>DNI</option>
                                        <option value="CE" @selected(old('doc_tipo') === 'CE')>Carné de extranjería</option>
                                        <option value="Pasaporte" @selected(old('doc_tipo') === 'Pasaporte')>Pasaporte</option>
                                        <option value="RUC" @selected(old('doc_tipo') === 'RUC')>RUC</option>
                                    </select>
                                </div>
                                <div class="contacto-field">
                                    <label for="doc_numero">N° de documento *</label>
                                    <input type="text" id="doc_numero" name="doc_numero" required placeholder="00000000" value="{{ old('doc_numero') }}">
                                </div>
                            </div>

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="telefono">Teléfono *</label>
                                    <input type="tel" id="telefono" name="telefono" required placeholder="+51 999 999 999" value="{{ old('telefono') }}">
                                </div>
                                <div class="contacto-field">
                                    <label for="correo">Correo electrónico *</label>
                                    <input type="email" id="correo" name="correo" required placeholder="correo@ejemplo.com" value="{{ old('correo') }}">
                                </div>
                            </div>

                            <div class="contacto-field">
                                <label for="direccion">Dirección completa</label>
                                <input type="text" id="direccion" name="direccion" placeholder="Calle, número, distrito" value="{{ old('direccion') }}">
                            </div>

                            <div class="contacto-field">
                                <label for="departamento">Departamento / Región</label>
                                <input type="text" id="departamento" name="departamento" placeholder="Ej.: Lima, Arequipa, Cusco..." value="{{ old('departamento') }}">
                            </div>

                            <h3 class="reclamo-section-title">2. Datos del reclamo</h3>

                            <div class="contacto-field">
                                <label for="tipo_tramite">Tipo de trámite *</label>
                                <div class="reclamo-radio-row">
                                    <label class="reclamo-radio">
                                        <input type="radio" name="tipo_tramite" value="Reclamo" required @checked(old('tipo_tramite') === 'Reclamo')>
                                        <span>Reclamo</span>
                                    </label>
                                    <label class="reclamo-radio">
                                        <input type="radio" name="tipo_tramite" value="Queja" @checked(old('tipo_tramite') === 'Queja')>
                                        <span>Queja</span>
                                    </label>
                                </div>
                            </div>

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="fecha_compra">Fecha de compra</label>
                                    <input type="date" id="fecha_compra" name="fecha_compra" value="{{ old('fecha_compra') }}">
                                </div>
                                <div class="contacto-field">
                                    <label for="pedido">N° de pedido (si tienes)</label>
                                    <input type="text" id="pedido" name="pedido" placeholder="Ej.: #1234" value="{{ old('pedido') }}">
                                </div>
                            </div>

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="producto">Producto o servicio *</label>
                                    <input type="text" id="producto" name="producto" required placeholder="Nombre del producto" value="{{ old('producto') }}">
                                </div>
                                <div class="contacto-field">
                                    <label for="monto">Monto reclamado (S/)</label>
                                    <input type="number" id="monto" name="monto" min="0" step="0.01" placeholder="0.00" value="{{ old('monto') }}">
                                </div>
                            </div>

                            <div class="contacto-form-row">
                                <div class="contacto-field">
                                    <label for="canal">Canal de compra</label>
                                    <select id="canal" name="canal">
                                        <option value="">Selecciona una opción</option>
                                        <option value="Tienda en línea" @selected(old('canal') === 'Tienda en línea')>Tienda en línea</option>
                                        <option value="WhatsApp" @selected(old('canal') === 'WhatsApp')>WhatsApp</option>
                                        <option value="Tienda física" @selected(old('canal') === 'Tienda física')>Tienda física</option>
                                        <option value="Otro" @selected(old('canal') === 'Otro')>Otro</option>
                                    </select>
                                </div>
                                <div class="contacto-field">
                                    <label for="medio_respuesta">Medio de respuesta *</label>
                                    <select id="medio_respuesta" name="medio_respuesta" required>
                                        <option value="Correo electrónico" @selected(old('medio_respuesta', 'Correo electrónico') === 'Correo electrónico')>Correo electrónico</option>
                                        <option value="Teléfono" @selected(old('medio_respuesta') === 'Teléfono')>Teléfono</option>
                                        <option value="WhatsApp" @selected(old('medio_respuesta') === 'WhatsApp')>WhatsApp</option>
                                    </select>
                                </div>
                            </div>

                            <div class="contacto-field">
                                <label for="detalle">Detalle del reclamo *</label>
                                <textarea id="detalle" name="detalle" rows="5" required placeholder="Describe qué ocurrió, cuándo y cómo...">{{ old('detalle') }}</textarea>
                            </div>

                            <div class="contacto-field">
                                <label for="solucion">Solución que solicitas *</label>
                                <textarea id="solucion" name="solucion" rows="3" required placeholder="Ej.: reposición, devolución del dinero, cambio...">{{ old('solucion') }}</textarea>
                            </div>

                            <label class="reclamo-check">
                                <input type="checkbox" name="declaracion" value="1" required @checked(old('declaracion'))>
                                <span>Declaro bajo protesta de verdad que los datos expuestos son veraces. *</span>
                            </label>

                            <button type="submit" class="btn btn-primary contacto-submit">
                                Registrar reclamo
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </main>
@endsection
