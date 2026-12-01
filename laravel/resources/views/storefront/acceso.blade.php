@extends('layouts.storefront-auth')

@section('title', 'Acceso — TANISH')
@section('meta_description', 'Inicia sesión en TANISH.')
@section('body_class', 'page-template page-template-page-acceso')

@section('content')
    <main class="page-main page-main--acceso">
        <section class="acceso-section">
            <div class="tanish-container">
                <div class="acceso-wrap">

                    <a class="acceso-back" href="{{ route('storefront.home') }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        Volver a la tienda
                    </a>

                    <div class="acceso-card">

                        <div class="acceso-head">
                            <div class="acceso-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <h2 class="acceso-title">Iniciar sesión</h2>
                            <p class="acceso-subtitle">Entra para gestionar el inventario y los pedidos de TANISH.</p>
                        </div>

                        @if ($errors->any())
                            <div class="acceso-error" role="alert">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form class="acceso-form" method="POST" action="{{ route('acceso.login') }}">
                            @csrf

                            <div class="acceso-field">
                                <label for="user_login">Usuario o correo electrónico</label>
                                <input type="text" name="log" id="user_login" class="input" value="{{ old('log') }}" autocomplete="username" autofocus required>
                            </div>

                            <div class="acceso-field">
                                <label for="user_pass">Contraseña</label>
                                <input type="password" name="pwd" id="user_pass" class="input" autocomplete="current-password" required>
                            </div>

                            <div class="acceso-field acceso-field--remember">
                                <label for="rememberme">
                                    <input type="checkbox" name="rememberme" id="rememberme" value="1" @checked(old('rememberme'))>
                                    Mantener la sesión iniciada
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary acceso-submit">
                                Iniciar sesión
                            </button>
                        </form>

                        <p class="acceso-foot">
                            ¿Necesitas ayuda? Escríbenos por
                            <a href="https://wa.me/{{ config('tanish.whatsapp_number') }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>.
                        </p>

                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection
