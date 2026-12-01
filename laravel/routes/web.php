<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicAuthController;
use App\Http\Controllers\PublicFormController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tienda pública (Laravel)
|--------------------------------------------------------------------------
|
| Catálogo nativo de TANISH. El carrito se materializa como una cotización
| que se envía por WhatsApp, el canal comercial de la marca.
|
*/

Route::get('/', [StorefrontController::class, 'home'])->name('storefront.home');
Route::get('/tienda', [StorefrontController::class, 'catalog'])->name('storefront.catalog');
Route::get('/shop', fn () => redirect()->route('storefront.catalog'))->name('storefront.shop');
Route::get('/producto/{identifier}', [StorefrontController::class, 'product'])->name('storefront.product');
Route::get('/product-category/{category:slug}', [StorefrontController::class, 'category'])->name('storefront.category');

Route::get('/cotizacion', [QuoteController::class, 'show'])->name('quote.show');
Route::post('/cotizacion/agregar/{product}', [QuoteController::class, 'add'])->name('quote.add');
Route::post('/cotizacion/actualizar/{product}', [QuoteController::class, 'update'])->name('quote.update');
Route::post('/cotizacion/quitar/{product}', [QuoteController::class, 'remove'])->name('quote.remove');
Route::post('/cotizacion/limpiar', [QuoteController::class, 'clear'])->name('quote.clear');
Route::get('/cotizacion/whatsapp', [QuoteController::class, 'whatsapp'])->name('quote.whatsapp');

Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/contacto', [PageController::class, 'contacto'])->name('contacto');
Route::post('/contacto', [PublicFormController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contacto.store');
Route::get('/libro-de-reclamaciones', [PageController::class, 'reclamaciones'])->name('reclamaciones');
Route::post('/libro-de-reclamaciones', [PublicFormController::class, 'claim'])
    ->middleware('throttle:5,1')
    ->name('reclamaciones.store');

Route::get('/acceso', [PublicAuthController::class, 'show'])->name('acceso');
Route::post('/acceso', [PublicAuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('acceso.login');
Route::post('/salir', [PublicAuthController::class, 'logout'])->name('logout');

// Compatibilidad con URLs históricas de WordPress/WooCommerce.
Route::redirect('/cart', '/cotizacion');
Route::redirect('/checkout', '/cotizacion');
Route::redirect('/my-account', '/acceso');
Route::redirect('/wp-login.php', '/acceso');
