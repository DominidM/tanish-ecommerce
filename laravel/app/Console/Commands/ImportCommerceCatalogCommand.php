<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSnapshot;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportCommerceCatalogCommand extends Command
{
    protected $signature = 'commerce:import-catalog';

    protected $description = 'Importa categorías, productos e imágenes desde los snapshots de WooCommerce al catálogo nativo de Laravel.';

    public function handle(): int
    {
        $categoryMap = [];

        foreach (ProductSnapshot::query()->orderBy('id')->cursor() as $snapshot) {
            foreach (($snapshot->payload['categories'] ?? []) as $category) {
                $wooId = (int) ($category['id'] ?? 0);
                $name = trim((string) ($category['name'] ?? ''));

                if ($wooId <= 0 || $name === '') {
                    continue;
                }

                $slug = trim((string) ($category['slug'] ?? '')) ?: Str::slug($name);

                $model = Category::updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name, 'is_active' => true]
                );

                $categoryMap[$wooId] = $model->id;
            }
        }

        $productCount = 0;
        $imageCount = 0;

        DB::transaction(function () use ($categoryMap, &$productCount, &$imageCount): void {
            ProductSnapshot::query()->orderBy('id')->each(function (ProductSnapshot $snapshot) use ($categoryMap, &$productCount, &$imageCount): void {
                $payload = $snapshot->payload ?? [];

                $categoryId = null;

                foreach (($payload['categories'] ?? []) as $category) {
                    $wooCategoryId = (int) ($category['id'] ?? 0);

                    if ($wooCategoryId > 0 && isset($categoryMap[$wooCategoryId])) {
                        $categoryId = $categoryMap[$wooCategoryId];
                        break;
                    }
                }

                $slug = trim((string) $snapshot->slug) ?: Str::slug($snapshot->name).'-'.$snapshot->woo_id;

                if (Product::query()->where('slug', $slug)->where('woo_id', '!=', $snapshot->woo_id)->exists()) {
                    $slug .= '-'.$snapshot->woo_id;
                }

                $sku = $snapshot->sku ?: null;

                if ($sku && Product::query()->where('sku', $sku)->where('woo_id', '!=', $snapshot->woo_id)->exists()) {
                    $sku .= '-'.$snapshot->woo_id;
                }

                $salePrice = $snapshot->sale_price !== null ? (float) $snapshot->sale_price : null;
                $price = $salePrice ?? (float) $snapshot->price;
                $compareAt = $salePrice !== null && $snapshot->regular_price !== null
                    ? (float) $snapshot->regular_price
                    : null;

                $description = (string) ($payload['description'] ?? '');
                $shortDescription = (string) ($payload['short_description'] ?? '');

                $product = Product::updateOrCreate(
                    ['woo_id' => $snapshot->woo_id],
                    [
                        'category_id' => $categoryId,
                        'sku' => $sku,
                        'name' => $snapshot->name,
                        'slug' => $slug,
                        'short_description' => $shortDescription !== '' ? $shortDescription : null,
                        'description' => $description !== '' ? $description : null,
                        'price' => $price,
                        'compare_at_price' => $compareAt,
                        'manage_stock' => (bool) $snapshot->manage_stock,
                        'stock_quantity' => (float) ($snapshot->stock_quantity ?? 0),
                        'stock_status' => $snapshot->stock_status ?: 'instock',
                        'is_active' => $snapshot->status === 'publish',
                        'image_url' => $snapshot->image_url,
                        'meta_title' => $snapshot->name,
                        'meta_description' => Str::limit(trim(strip_tags($description)), 160) ?: null,
                    ]
                );

                $product->images()->delete();

                /** @var Collection<int, array{url: string, alt: ?string}> $images */
                $images = collect($payload['images'] ?? [])
                    ->map(fn (array $image): array => [
                        'url' => (string) ($image['src'] ?? ''),
                        'alt' => isset($image['alt']) ? (string) $image['alt'] : null,
                    ])
                    ->filter(fn (array $image): bool => $image['url'] !== '')
                    ->values();

                if ($images->isEmpty() && filled($snapshot->image_url)) {
                    $images = collect([[
                        'url' => (string) $snapshot->image_url,
                        'alt' => $snapshot->name,
                    ]]);
                }

                foreach ($images as $index => $image) {
                    $product->images()->create([
                        'url' => $image['url'],
                        'alt' => $image['alt'],
                        'sort_order' => $index,
                    ]);
                    $imageCount++;
                }

                if (blank($product->image_url) && $images->isNotEmpty()) {
                    $product->update(['image_url' => $images->first()['url']]);
                }

                $productCount++;
            });
        });

        $this->info(sprintf(
            'Importación completa: %d categorías, %d productos, %d imágenes.',
            Category::query()->count(),
            $productCount,
            $imageCount
        ));

        return self::SUCCESS;
    }
}
