<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class QuoteService
{
    /**
     * @return array<string, int>
     */
    public function quote(): array
    {
        /** @var array<string, int> $quote */
        $quote = session('quote', []);

        return $quote;
    }

    public function count(): int
    {
        return (int) array_sum($this->quote());
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $quote = $this->quote();

        $key = (string) $product->id;
        $quote[$key] = ($quote[$key] ?? 0) + $quantity;

        session(['quote' => $quote]);
    }

    public function update(Product $product, int $quantity): void
    {
        $quote = $this->quote();
        $key = (string) $product->id;

        if ($quantity <= 0) {
            unset($quote[$key]);
        } else {
            $quote[$key] = $quantity;
        }

        session(['quote' => $quote]);
    }

    public function remove(Product $product): void
    {
        $quote = $this->quote();
        unset($quote[(string) $product->id]);

        session(['quote' => $quote]);
    }

    public function clear(): void
    {
        session()->forget('quote');
    }

    /**
     * @return array{0: Collection<int, array{product: Product, quantity: int, subtotal: float}>, 1: float}
     */
    public function items(): array
    {
        $quote = $this->quote();

        $products = Product::query()
            ->whereIn('id', array_keys($quote))
            ->get()
            ->keyBy('id');

        $items = collect($quote)
            ->map(function (int $quantity, int|string $productId) use ($products): ?array {
                $product = $products->get((int) $productId);

                if (! $product instanceof Product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => (float) $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();

        return [$items, (float) $items->sum('subtotal')];
    }
}
