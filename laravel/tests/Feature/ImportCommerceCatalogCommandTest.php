<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductSnapshot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportCommerceCatalogCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_categories_products_and_images(): void
    {
        ProductSnapshot::create([
            'woo_id' => 77,
            'sku' => 'CUA-008',
            'name' => 'Block de Dibujo A4 20 Hojas',
            'slug' => 'block-de-dibujo-a4-20-hojas',
            'type' => 'simple',
            'status' => 'publish',
            'price' => 4.50,
            'regular_price' => 4.50,
            'sale_price' => 4.00,
            'manage_stock' => true,
            'stock_quantity' => 50,
            'stock_status' => 'instock',
            'category_ids' => [52],
            'image_url' => 'https://example.com/main.jpg',
            'payload' => [
                'description' => '<p>Block de hojas gruesas para dibujo.</p>',
                'short_description' => 'Block A4',
                'categories' => [
                    ['id' => 52, 'name' => 'Cuadernos', 'slug' => 'cuadernos'],
                ],
                'images' => [
                    ['src' => 'https://example.com/1.jpg', 'alt' => 'Imagen 1'],
                    ['src' => 'https://example.com/2.jpg', 'alt' => 'Imagen 2'],
                ],
            ],
        ]);

        $this->artisan('commerce:import-catalog')->assertExitCode(0);

        $this->assertDatabaseHas('categories', [
            'slug' => 'cuadernos',
            'name' => 'Cuadernos',
        ]);

        $product = Product::query()->where('woo_id', 77)->firstOrFail();

        $this->assertSame('Block de Dibujo A4 20 Hojas', $product->name);
        $this->assertSame('4.00', $product->price);
        $this->assertSame('4.50', $product->compare_at_price);
        $this->assertSame('50.00', $product->stock_quantity);
        $this->assertTrue($product->is_active);
        $this->assertSame('https://example.com/main.jpg', $product->image_url);
        $this->assertCount(2, $product->images);
    }
}
