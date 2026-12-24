<?php

namespace Tests\Feature;

use App\Filament\Auth\LoginResponse;
use App\Filament\Resources\InventoryMovements\InventoryMovementResource;
use App\Models\FormSubmission;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use App\Services\OrderService;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_panel_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_the_admin_origin_redirects_to_the_public_panel_url(): void
    {
        $this->get('http://admin.185.176.254.183.nip.io/admin')
            ->assertRedirect(config('app.url').'/admin');
    }

    public function test_the_login_uses_the_custom_response(): void
    {
        $this->assertInstanceOf(
            LoginResponse::class,
            app(\Filament\Auth\Http\Responses\Contracts\LoginResponse::class)
        );
    }

    public function test_the_login_page_uses_a_username_field(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Usuario');
    }

    public function test_a_user_can_authenticate_with_a_username(): void
    {
        $user = User::factory()->create([
            'username' => 'tanish_admin',
            'password' => 'secret-password',
        ]);

        $this->assertTrue(Auth::attempt([
            'username' => 'tanish_admin',
            'password' => 'secret-password',
        ]));

        $this->assertAuthenticatedAs($user);
    }

    public function test_an_administrator_can_access_the_panel(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_all_resource_pages_render_for_an_administrator(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach ([
            '/admin',
            '/admin/inventory-movements',
            '/admin/inventory-movements/create',
            '/admin/form-submissions',
            '/admin/quotes',
            '/admin/orders',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/products',
            '/admin/products/create',
        ] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_detail_pages_render_json_payloads_without_errors(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $submission = FormSubmission::create([
            'type' => 'contacto',
            'name' => 'Cliente Prueba',
            'email' => 'cliente@example.com',
            'phone' => '+51 999 999 999',
            'payload' => [
                'nombres' => 'Cliente',
                'apellidos' => 'Prueba',
                'descripcion' => 'Consulta de prueba',
            ],
        ]);

        $this->actingAs($user)
            ->get("/admin/form-submissions/{$submission->id}")
            ->assertOk()
            ->assertSee('Detalle');
    }

    public function test_quote_and_order_detail_pages_render_for_an_administrator(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $product = Product::create([
            'sku' => 'SKU-ADMIN',
            'name' => 'Cuaderno de prueba',
            'slug' => 'cuaderno-de-prueba',
            'price' => 10,
            'manage_stock' => true,
            'stock_quantity' => 10,
            'stock_status' => 'instock',
            'is_active' => true,
        ]);

        $this->actingAs($user);

        app(QuoteService::class)->add($product, 2);
        $quote = Quote::query()->firstOrFail();
        $order = app(OrderService::class)->createFromQuote($quote, [
            'name' => 'Cliente Prueba',
            'email' => 'cliente@example.com',
        ]);

        $this->get("/admin/quotes/{$quote->id}")
            ->assertOk()
            ->assertSee('Productos');

        $this->get("/admin/orders/{$order->id}")
            ->assertOk()
            ->assertSee('Pagos')
            ->assertSee('Comprobantes');
    }

    public function test_a_sales_user_cannot_open_the_inventory_create_page(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VENTAS]);

        $this->actingAs($user)->get('/admin/inventory-movements/create')->assertForbidden();
    }

    public function test_an_unknown_role_cannot_access_the_panel(): void
    {
        $user = User::factory()->create(['role' => 'invitado']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_only_admin_and_warehouse_roles_can_create_inventory_movements(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ALMACEN]));
        $this->assertTrue(InventoryMovementResource::canCreate());

        $this->actingAs(User::factory()->create(['role' => User::ROLE_VENTAS]));
        $this->assertFalse(InventoryMovementResource::canCreate());

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->assertTrue(InventoryMovementResource::canCreate());
    }

    public function test_sales_user_can_view_quotes_and_orders(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VENTAS]);

        $this->actingAs($user)->get('/admin/quotes')->assertOk();
        $this->actingAs($user)->get('/admin/orders')->assertOk();
    }

    public function test_warehouse_user_cannot_view_commercial_resources(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ALMACEN]);

        $this->actingAs($user)->get('/admin/quotes')->assertForbidden();
        $this->actingAs($user)->get('/admin/orders')->assertForbidden();
        $this->actingAs($user)->get('/admin/form-submissions')->assertForbidden();
    }
}
