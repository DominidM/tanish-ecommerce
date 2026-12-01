<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->foreignId('product_id')
                ->nullable()
                ->after('product_snapshot_id')
                ->constrained()
                ->nullOnDelete();
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->unsignedBigInteger('woo_product_id')->nullable()->change();
        });

        DB::table('inventory_movements')
            ->whereNotNull('woo_product_id')
            ->update([
                'product_id' => DB::raw(
                    '(SELECT products.id FROM products WHERE products.woo_id = inventory_movements.woo_product_id LIMIT 1)'
                ),
            ]);
    }

    public function down(): void
    {
        DB::table('inventory_movements')
            ->whereNull('woo_product_id')
            ->update(['woo_product_id' => 0]);

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn('product_id');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->unsignedBigInteger('woo_product_id')->nullable(false)->change();
        });
    }
};
