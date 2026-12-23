<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class StorefrontController extends Controller
{
    /**
     * Columnas mínimas para tarjetas de producto (portada, catálogo y relacionados).
     */
    private const CARD_COLUMNS = [
        'id',
        'name',
        'slug',
        'price',
        'compare_at_price',
        'manage_stock',
        'stock_quantity',
        'stock_status',
        'image_url',
    ];

    public function home(): View
    {
        $products = Product::query()
            ->active()
            ->select(self::CARD_COLUMNS)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('storefront.home', [
            'products' => $products,
            'categories' => $this->categories(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $query = Product::query()
            ->active()
            ->select(self::CARD_COLUMNS);

        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $category = (int) $request->query('categoria', 0);

        if ($category > 0) {
            $query->where('category_id', $category);
        }

        $products = $query
            ->orderBy('name')
            ->paginate((int) config('tanish.front.products_per_page', 9))
            ->withQueryString();

        return view('storefront.catalog', [
            'products' => $products,
            'categories' => $this->categories(),
            'search' => $search,
            'category' => $category,
            'categoryModel' => null,
        ]);
    }

    public function category(Category $category): View
    {
        $products = Product::query()
            ->active()
            ->select(self::CARD_COLUMNS)
            ->where('category_id', $category->id)
            ->orderBy('name')
            ->paginate((int) config('tanish.front.products_per_page', 9))
            ->withQueryString();

        return view('storefront.catalog', [
            'products' => $products,
            'categories' => $this->categories(),
            'search' => '',
            'category' => $category->id,
            'categoryModel' => $category,
        ]);
    }

    public function product(string $identifier): View
    {
        $product = Product::query()
            ->active()
            ->with([
                'images:id,product_id,url,alt,sort_order',
                'category:id,name,slug',
            ])
            ->where(function (Builder $builder) use ($identifier): void {
                $builder->where('slug', $identifier)
                    ->orWhere('id', $identifier);
            })
            ->firstOrFail();

        $related = Product::query()
            ->active()
            ->select(self::CARD_COLUMNS)
            ->whereKeyNot($product->getKey())
            ->when(
                $product->category_id,
                fn (Builder $query) => $query->where('category_id', $product->category_id)
            )
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('storefront.product', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()
            ->active()
            ->select(['id', 'name', 'slug', 'image_url', 'sort_order'])
            ->withCount(['products' => fn (Builder $query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(12)
            ->get();
    }
}
