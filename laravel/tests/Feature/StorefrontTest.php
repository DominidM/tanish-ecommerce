<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_lists_published_products(): void
    {
        $this->product(['name' => 'Cuaderno A4']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cuaderno A4')
            ->assertSee('TANISH');
    }

    public function test_the_catalog_can_be_searched(): void
    {
        $this->product(['name' => 'Lapicero gel', 'sku' => 'LAP-1']);
        $this->product(['name' => 'Mochila escolar', 'sku' => 'MOC-1', 'slug' => 'mochila']);

        $this->get('/tienda?q=Lapicero')
            ->assertOk()
            ->assertSee('Lapicero gel')
            ->assertDontSee('Mochila escolar');
    }

    public function test_a_product_detail_page_is_rendered(): void
    {
        $this->product(['name' => 'Grapadora metálica', 'slug' => 'grapadora']);

        $this->get('/producto/grapadora')
            ->assertOk()
            ->assertSee('Grapadora metálica');

        $this->get('/producto/no-existe')->assertNotFound();
    }

    public function test_products_can_be_added_and_removed_from_the_quote(): void
    {
        $product = $this->product(['slug' => 'cuaderno', 'price' => 10]);

        $this->post(route('quote.add', $product), ['quantity' => 2])
            ->assertRedirect()
            ->assertSessionHas('quote_id');

        $this->assertDatabaseHas('quotes', [
            'status' => 'open',
            'items_count' => 2,
            'total' => 20,
        ]);

        $this->assertDatabaseHas('quote_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 10,
            'subtotal' => 20,
        ]);

        $this->get('/cotizacion')
            ->assertOk()
            ->assertSee('Cuaderno de prueba')
            ->assertSee('20.00');

        $this->post(route('quote.remove', $product))->assertRedirect(route('quote.show'));

        $this->assertDatabaseCount('quotes', 0);
        $this->assertDatabaseCount('quote_items', 0);

        $this->get('/cotizacion')->assertSee('Tu carrito está vacío');
    }

    public function test_the_quote_can_be_sent_to_whatsapp(): void
    {
        $product = $this->product(['slug' => 'cuaderno', 'price' => 10]);

        $this->post(route('quote.add', $product), ['quantity' => 1]);

        $this->assertDatabaseHas('quotes', ['status' => 'open', 'items_count' => 1]);

        $response = $this->get(route('quote.whatsapp'));

        $response->assertRedirect();

        $location = $response->headers->get('Location');

        $this->assertStringContainsString('https://wa.me/'.config('tanish.whatsapp_number'), $location);
        $this->assertStringContainsString(rawurlencode('Cuaderno de prueba'), $location);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'sku' => 'SKU-1',
            'name' => 'Cuaderno de prueba',
            'slug' => 'cuaderno-de-prueba',
            'price' => 10,
            'manage_stock' => true,
            'stock_quantity' => 20,
            'stock_status' => 'instock',
            'is_active' => true,
            'description' => 'Descripción de prueba',
        ], $overrides));
    }
}
