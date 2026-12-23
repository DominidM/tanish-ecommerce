<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'id'], 'products_active_id_index');
            $table->index(['is_active', 'name'], 'products_active_name_index');
            $table->index(['is_active', 'category_id', 'name'], 'products_active_category_name_index');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order', 'name'], 'categories_active_sort_name_index');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->index(['product_id', 'sort_order'], 'product_images_product_sort_index');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_active_id_index');
            $table->dropIndex('products_active_name_index');
            $table->dropIndex('products_active_category_name_index');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_active_sort_name_index');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex('product_images_product_sort_index');
        });
    }
};
