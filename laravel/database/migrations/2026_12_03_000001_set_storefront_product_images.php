<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $files = [
            'cinta-adhesiva-pegafan-cristalino-12mm.jpg',
            'pinceles-kum-set-x3.jpg',
            'resaltadores-faber-castell-textliner-plus-x5.jpg',
            'IMAGEN_016.jpeg',
            'IMAGEN_030.png',
        ];

        foreach ($files as $file) {
            $old = 'https://tanish-proxy.solvegrades.workers.dev/wp-content/uploads/2026/10/'.$file;
            $new = '/images/products/'.$file;

            DB::table('product_images')
                ->where('url', $old)
                ->update(['url' => $new, 'updated_at' => now()]);

            DB::table('products')
                ->where('image_url', $old)
                ->update(['image_url' => $new, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        $files = [
            'cinta-adhesiva-pegafan-cristalino-12mm.jpg',
            'pinceles-kum-set-x3.jpg',
            'resaltadores-faber-castell-textliner-plus-x5.jpg',
            'IMAGEN_016.jpeg',
            'IMAGEN_030.png',
        ];

        foreach ($files as $file) {
            $old = 'https://tanish-proxy.solvegrades.workers.dev/wp-content/uploads/2026/10/'.$file;
            $new = '/images/products/'.$file;

            DB::table('product_images')
                ->where('url', $new)
                ->update(['url' => $old, 'updated_at' => now()]);

            DB::table('products')
                ->where('image_url', $new)
                ->update(['image_url' => $old, 'updated_at' => now()]);
        }
    }
};
