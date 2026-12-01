<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $images = [
            'colores-y-arte' => '/images/storefront/categoria-colores-y-arte.jpg',
            'cuadernos' => '/images/storefront/categoria-cuadernos.jpg',
            'escritura' => '/images/storefront/categoria-escritura.jpg',
            'oficina-y-archivo' => '/images/storefront/categoria-oficina-y-archivo.jpg',
        ];

        foreach ($images as $slug => $path) {
            DB::table('categories')
                ->where('slug', $slug)
                ->update(['image_url' => $path, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('categories')
            ->whereIn('slug', [
                'colores-y-arte',
                'cuadernos',
                'escritura',
                'oficina-y-archivo',
            ])
            ->update(['image_url' => null]);
    }
};
