<?php

namespace App\Services\Inventory;

use App\Exceptions\InventoryException;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Aplica un movimiento manual sobre el catálogo nativo.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function apply(
        int $productId,
        string $type,
        float $quantity,
        string $reason,
        ?int $userId = null,
        string $source = InventoryMovement::SOURCE_MANUAL,
        ?string $reference = null,
        array $metadata = [],
    ): InventoryMovement {
        $this->assertValid($type, $quantity, $reason);

        return $this->withStockLock($productId, function () use (
            $productId, $type, $quantity, $reason, $userId, $source, $reference, $metadata
        ): InventoryMovement {
            return DB::transaction(function () use (
                $productId, $type, $quantity, $reason, $userId, $source, $reference, $metadata
            ): InventoryMovement {
                $query = Product::query();

                if (DB::getDriverName() !== 'sqlite') {
                    $query->lockForUpdate();
                }

                $product = $query->find($productId);

                if (! $product instanceof Product) {
                    throw InventoryException::invalidQuantity('El producto seleccionado no existe.');
                }

                if (! $product->manage_stock) {
                    throw InventoryException::invalidQuantity(
                        'El producto no tiene activada la gestión de stock.'
                    );
                }

                $stockBefore = (float) ($product->stock_quantity ?? 0);

                $stockAfter = match ($type) {
                    InventoryMovement::TYPE_ENTRY => $stockBefore + $quantity,
                    InventoryMovement::TYPE_EXIT => $stockBefore - $quantity,
                    InventoryMovement::TYPE_ADJUSTMENT => $quantity,
                };

                if ($stockAfter < 0) {
                    throw InventoryException::insufficientStock($stockBefore, $quantity);
                }

                $product->forceFill([
                    'stock_quantity' => $stockAfter,
                    'stock_status' => $stockAfter > 0 ? 'instock' : 'outofstock',
                ])->save();

                $attributes = [
                    'source' => $source,
                    'reference' => $reference,
                    'product_id' => $product->id,
                    'movement_type' => $type,
                ];

                $values = [
                    'quantity_change' => round($stockAfter - $stockBefore, 2),
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reason' => $reason,
                    'user_id' => $userId,
                    'metadata' => $metadata,
                ];

                if ($reference === null) {
                    return InventoryMovement::create($attributes + $values);
                }

                return InventoryMovement::firstOrCreate($attributes, $values);
            });
        });
    }

    private function assertValid(string $type, float $quantity, string $reason): void
    {
        if (! in_array($type, [
            InventoryMovement::TYPE_ENTRY,
            InventoryMovement::TYPE_EXIT,
            InventoryMovement::TYPE_ADJUSTMENT,
        ], true)) {
            throw InventoryException::invalidType($type);
        }

        if ($type !== InventoryMovement::TYPE_ADJUSTMENT && $quantity <= 0) {
            throw InventoryException::invalidQuantity('La cantidad debe ser mayor que cero.');
        }

        if ($type === InventoryMovement::TYPE_ADJUSTMENT && $quantity < 0) {
            throw InventoryException::invalidQuantity('El stock ajustado no puede ser negativo.');
        }

        if (trim($reason) === '') {
            throw InventoryException::missingReason();
        }
    }

    private function withStockLock(int $productId, callable $callback): mixed
    {
        return Cache::lock("tanish:stock:{$productId}", 15)->block(10, $callback);
    }
}
