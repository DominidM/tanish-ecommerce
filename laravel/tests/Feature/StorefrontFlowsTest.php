<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_by_category_and_hides_inactive_products(): void
    {
        $cuadernos = $this->category('Cuadernos', 'cuadernos');
        $escritura = $this->category('Escritura', 'escritura');

        $this->product(['name' => 'Cuaderno A4', 'slug' => 'cuaderno-a4', 'category_id' => $cuadernos->id]);
        $this->product(['name' => 'Lapicero gel', 'slug' => 'lapicero-gel', 'category_id' => $escritura->id]);
        $this->product(['name' => 'Cuaderno Oculto', 'slug' => 'cuaderno-oculto', 'category_id' => $cuadernos->id, 'is_active' => false]);

        $this->get('/tienda?categoria='.$cuadernos->id)
            ->assertOk()
            ->assertSee('Cuaderno A4')
            ->assertDontSee('Lapicero gel')
            ->assertDontSee('Cuaderno Oculto');

        $this->get('/producto/cuaderno-oculto')->assertNotFound();
    }

    public function test_category_page_lists_only_its_active_products(): void
    {
        $cuadernos = $this->category('Cuadernos', 'cuadernos');
        $escritura = $this->category('Escritura', 'escritura');

        $this->product(['name' => 'Cuaderno A4', 'slug' => 'cuaderno-a4', 'category_id' => $cuadernos->id]);
        $this->product(['name' => 'Lapicero gel', 'slug' => 'lapicero-gel', 'category_id' => $escritura->id]);

        $this->get('/product-category/cuadernos')
            ->assertOk()
            ->assertSee('Cuaderno A4')
            ->assertDontSee('Lapicero gel');
    }

    public function test_catalog_can_be_searched_by_sku(): void
    {
        $this->product(['name' => 'Cuaderno A4', 'slug' => 'cuaderno-a4', 'sku' => 'CUA-100']);
        $this->product(['name' => 'Mochila escolar', 'slug' => 'mochila-escolar', 'sku' => 'MOC-200']);

        $this->get('/tienda?q=MOC-200')
            ->assertOk()
            ->assertSee('Mochila escolar')
            ->assertDontSee('Cuaderno A4');
    }

    public function test_an_empty_quote_redirects_whatsapp_button_to_catalog(): void
    {
        $this->get(route('quote.whatsapp'))
            ->assertRedirect(route('storefront.catalog'));
    }

    public function test_an_out_of_stock_product_still_renders_without_add_button_enabled(): void
    {
        $product = $this->product([
            'name' => 'Producto Agotado',
            'slug' => 'producto-agotado',
            'manage_stock' => true,
            'stock_quantity' => 0,
            'stock_status' => 'outofstock',
        ]);

        $this->get('/producto/'.$product->slug)
            ->assertOk()
            ->assertSee('Producto Agotado')
            ->assertSee('Agotado')
            ->assertSee('disabled', false);
    }

    private function category(string $name, string $slug): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'sku' => 'SKU-'.uniqid(),
            'name' => 'Producto de prueba',
            'slug' => 'producto-de-prueba',
            'price' => 10,
            'manage_stock' => true,
            'stock_quantity' => 20,
            'stock_status' => 'instock',
            'is_active' => true,
        ], $overrides));
    }
}
