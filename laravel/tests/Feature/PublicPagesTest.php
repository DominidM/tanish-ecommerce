<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $category = $this->category();
        $product = $this->product($category);

        $this->get('/')
            ->assertOk()
            ->assertSee('TANISH')
            ->assertSee('Compra por categoría');

        $this->get('/tienda')
            ->assertOk()
            ->assertSee('Tienda')
            ->assertSee($category->name);

        $this->get('/producto/'.$product->slug)
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Agregar al carrito');

        $this->get('/product-category/'.$category->slug)
            ->assertOk()
            ->assertSee($category->name);

        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('Nosotros');

        $this->get('/contacto')
            ->assertOk()
            ->assertSee('Escríbenos');

        $this->get('/libro-de-reclamaciones')
            ->assertOk()
            ->assertSee('Libro de Reclamaciones');

        $this->get('/acceso')
            ->assertOk()
            ->assertSee('Iniciar sesión');
    }

    public function test_legacy_wordpress_urls_redirect(): void
    {
        $this->get('/shop')->assertRedirect('/tienda');
        $this->get('/cart')->assertRedirect('/cotizacion');
        $this->get('/checkout')->assertRedirect('/cotizacion');
        $this->get('/my-account')->assertRedirect('/acceso');
        $this->get('/tienda/')->assertOk();
    }

    public function test_the_custom_404_page_renders(): void
    {
        $this->get('/no-existe')
            ->assertNotFound()
            ->assertSee('No encontramos lo que buscabas');
    }

    private function category(): Category
    {
        return Category::create([
            'name' => 'Cuadernos',
            'slug' => 'cuadernos',
            'is_active' => true,
        ]);
    }

    private function product(Category $category): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'sku' => 'CUAD-001',
            'name' => 'Cuaderno A4',
            'slug' => 'cuaderno-a4',
            'price' => 12.90,
            'manage_stock' => true,
            'stock_quantity' => 10,
            'stock_status' => 'instock',
            'is_active' => true,
        ]);
    }
}
