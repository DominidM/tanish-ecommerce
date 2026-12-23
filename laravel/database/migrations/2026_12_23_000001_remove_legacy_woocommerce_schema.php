<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (Schema::hasTable('inventory_movements') && Schema::hasColumn('inventory_movements', 'product_snapshot_id')) {
            if ($driver === 'sqlite') {
                $this->rebuildInventoryMovementsOnSqlite();
            } else {
                Schema::table('inventory_movements', function (Blueprint $table) {
                    $table->dropUnique('inventory_movements_idempotency');
                    $table->dropForeign(['product_snapshot_id']);
                    $table->dropColumn(['product_snapshot_id', 'woo_product_id']);
                });

                Schema::table('inventory_movements', function (Blueprint $table) {
                    $table->unique(
                        ['source', 'reference', 'product_id', 'movement_type'],
                        'inventory_movements_idempotency'
                    );
                });
            }
        }

        if (Schema::hasColumn('products', 'woo_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique(['woo_id']);
                $table->dropColumn('woo_id');
            });
        }

        foreach ([
            'analytics_events',
            'notification_logs',
            'webhook_events',
            'product_snapshots',
            'order_snapshots',
            'customer_snapshots',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        // Limpieza irreversible del legado WooCommerce. Si se necesita
        // recuperar datos, restaurar desde el backup de producción.
    }

    private function rebuildInventoryMovementsOnSqlite(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('inventory_movements_new');

        Schema::create('inventory_movements_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('movement_type', 16);
            $table->decimal('quantity_change', 12, 2);
            $table->decimal('stock_before', 12, 2);
            $table->decimal('stock_after', 12, 2);
            $table->text('reason');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source', 32)->default('manual');
            $table->string('reference', 191)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        DB::table('inventory_movements')->orderBy('id')->each(function (object $row): void {
            DB::table('inventory_movements_new')->insert([
                'id' => $row->id,
                'product_id' => $row->product_id,
                'movement_type' => $row->movement_type,
                'quantity_change' => $row->quantity_change,
                'stock_before' => $row->stock_before,
                'stock_after' => $row->stock_after,
                'reason' => $row->reason,
                'user_id' => $row->user_id,
                'source' => $row->source,
                'reference' => $row->reference,
                'metadata' => $row->metadata,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        });

        Schema::drop('inventory_movements');
        Schema::rename('inventory_movements_new', 'inventory_movements');

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('movement_type');
            $table->index('source');
            $table->index('reference');
            $table->unique(
                ['source', 'reference', 'product_id', 'movement_type'],
                'inventory_movements_idempotency'
            );
        });

        Schema::enableForeignKeyConstraints();
    }
};
