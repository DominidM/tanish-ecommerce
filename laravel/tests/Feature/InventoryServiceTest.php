<?php

namespace Tests\Feature;

use App\Exceptions\InventoryException;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use App\Services\Inventory\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_entry_increases_stock_and_records_a_movement(): void
    {
        $product = $this->product(stock: 10);

        $movement = app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_ENTRY,
            5,
            'Compra a proveedor'
        );

        $this->assertSame('5.00', $movement->quantity_change);
        $this->assertSame('10.00', $movement->stock_before);
        $this->assertSame('15.00', $movement->stock_after);
        $this->assertSame($product->id, $movement->product_id);
        $this->assertSame('15.00', $product->fresh()->stock_quantity);
        $this->assertSame('instock', $product->fresh()->stock_status);
    }

    public function test_an_exit_cannot_exceed_available_stock(): void
    {
        $product = $this->product(stock: 3);

        $this->expectException(InventoryException::class);

        try {
            app(InventoryService::class)->apply(
                $product->id,
                InventoryMovement::TYPE_EXIT,
                10,
                'Venta'
            );
        } finally {
            $this->assertDatabaseCount('inventory_movements', 0);
            $this->assertSame('3.00', $product->fresh()->stock_quantity);
        }
    }

    public function test_an_adjustment_sets_the_final_stock(): void
    {
        $product = $this->product(stock: 10);

        $movement = app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_ADJUSTMENT,
            4,
            'Conteo físico'
        );

        $this->assertSame('-6.00', $movement->quantity_change);
        $this->assertSame('4.00', $movement->stock_after);
        $this->assertSame('4.00', $product->fresh()->stock_quantity);
    }

    public function test_repeated_manual_movements_are_not_deduplicated(): void
    {
        $product = $this->product(stock: 10);

        app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_ENTRY,
            1,
            'Reposición'
        );

        app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_ENTRY,
            2,
            'Reposición'
        );

        $this->assertDatabaseCount('inventory_movements', 2);
        $this->assertSame('13.00', $product->fresh()->stock_quantity);
    }

    public function test_the_movement_records_the_authenticated_user(): void
    {
        $product = $this->product(stock: 10);
        $user = User::factory()->create(['role' => User::ROLE_ALMACEN]);

        $movement = app(InventoryService::class)->apply(
            $product->id,
            InventoryMovement::TYPE_ENTRY,
            2,
            'Reposición',
            $user->id
        );

        $this->assertSame($user->id, $movement->user_id);
    }

    private function product(float $stock): Product
    {
        return Product::create([
            'sku' => 'POLO-001',
            'name' => 'Polo TANISH',
            'slug' => 'polo-tanish',
            'price' => 29.9,
            'manage_stock' => true,
            'stock_quantity' => $stock,
            'stock_status' => $stock > 0 ? 'instock' : 'outofstock',
            'is_active' => true,
        ]);
    }
}
