<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $products = Product::query()
            ->active()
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
        $query = Product::query()->active();

        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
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
            ->with(['images', 'category'])
            ->where(function ($builder) use ($identifier): void {
                $builder->where('slug', $identifier)
                    ->orWhere('id', $identifier);
            })
            ->firstOrFail();

        $related = Product::query()
            ->active()
            ->with('images')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->inRandomOrder()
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
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(12)
            ->get();
    }
}
