<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'woo_id',
        'sku',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'compare_at_price',
        'cost',
        'manage_stock',
        'stock_quantity',
        'stock_status',
        'is_active',
        'is_featured',
        'weight',
        'image_url',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'cost' => 'decimal:2',
            'weight' => 'decimal:2',
            'manage_stock' => 'boolean',
            'stock_quantity' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function isInStock(): bool
    {
        return $this->manage_stock
            ? (float) $this->stock_quantity > 0
            : $this->stock_status === 'instock';
    }

    public function isLowStock(int $threshold = 5): bool
    {
        return $this->manage_stock
            && (float) $this->stock_quantity > 0
            && (float) $this->stock_quantity <= $threshold;
    }

    public function imageUrl(): ?string
    {
        if (blank($this->image_url)) {
            return null;
        }

        return Str::startsWith($this->image_url, ['http://', 'https://'])
            ? $this->image_url
            : asset($this->image_url);
    }
}
