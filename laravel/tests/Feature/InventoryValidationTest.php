<?php

namespace Tests\Feature;

use App\Exceptions\InventoryException;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\Inventory\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_exiting_all_stock_marks_the_product_as_out_of_stock(): void
    {
        $product = $this->product(['stock_quantity' => 5]);

        $movement = app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_EXIT,
            5,
            'Venta de todo el stock'
        );

        $this->assertSame('-5.00', $movement->quantity_change);
        $this->assertSame('0.00', $movement->stock_after);
        $this->assertSame('0.00', $product->fresh()->stock_quantity);
        $this->assertSame('outofstock', $product->fresh()->stock_status);
    }

    public function test_invalid_movement_type_is_rejected(): void
    {
        $product = $this->product();

        $this->expectException(InventoryException::class);

        app(InventoryService::class)->apply($product->id, 'transfer', 1, 'Movimiento inválido');
    }

    public function test_negative_adjustment_is_rejected(): void
    {
        $product = $this->product();

        $this->expectException(InventoryException::class);

        app(InventoryService::class)->apply($product->id, InventoryMovement::TYPE_ADJUSTMENT, -1, 'Conteo negativo');
    }

    public function test_missing_reason_is_rejected(): void
    {
        $product = $this->product();

        $this->expectException(InventoryException::class);

        app(InventoryService::class)->apply($product->id, InventoryMovement::TYPE_ENTRY, 1, '   ');
    }

    public function test_product_without_stock_management_is_rejected(): void
    {
        $product = $this->product(['manage_stock' => false]);

        $this->expectException(InventoryException::class);

        try {
            app(InventoryService::class)->apply($product->id, InventoryMovement::TYPE_ENTRY, 1, 'Reposición');
        } finally {
            $this->assertDatabaseCount('inventory_movements', 0);
        }
    }

    public function test_unknown_product_is_rejected(): void
    {
        $this->expectException(InventoryException::class);

        app(InventoryService::class)->apply(999999, InventoryMovement::TYPE_ENTRY, 1, 'Reposición');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'sku' => 'SKU-'.uniqid(),
            'name' => 'Producto de prueba',
            'slug' => 'producto-de-prueba-'.uniqid(),
            'price' => 10,
            'manage_stock' => true,
            'stock_quantity' => 10,
            'stock_status' => 'instock',
            'is_active' => true,
        ], $overrides));
    }
}
