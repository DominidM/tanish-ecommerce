<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteItem;
use Illuminate\Support\Collection;

class QuoteService
{
    /**
     * @return array{0: Collection<int, array{product: Product, quantity: int, subtotal: float}>, 1: float, 2: int}
     */
    public function summary(): array
    {
        $quote = $this->current();

        if (! $quote instanceof Quote) {
            return [collect(), 0.0, 0];
        }

        $quote->loadMissing('items.product');

        $items = $quote->items
            ->filter(fn (QuoteItem $item): bool => $item->product?->is_active === true)
            ->map(function (QuoteItem $item): array {
                $quantity = (int) $item->quantity;

                return [
                    'product' => $item->product,
                    'quantity' => $quantity,
                    'subtotal' => (float) $item->product->price * $quantity,
                ];
            })
            ->values();

        $total = round((float) $items->sum('subtotal'), 2);
        $count = (int) $items->sum('quantity');

        return [$items, $total, $count];
    }

    /**
     * @return array{0: Collection<int, array{product: Product, quantity: int, subtotal: float}>, 1: float}
     */
    public function items(): array
    {
        [$items, $total] = $this->summary();

        return [$items, $total];
    }

    public function count(): int
    {
        return $this->summary()[2];
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quote = $this->resolveQuote(true);
        $quantity = max(1, $quantity);

        if ($quote->status === Quote::STATUS_ABANDONED) {
            $quote->status = Quote::STATUS_OPEN;
        }

        $item = $quote->items()->where('product_id', $product->id)->first();
        $newQuantity = ($item?->quantity ?? 0) + $quantity;

        $quote->items()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity' => $newQuantity,
                'unit_price' => $product->price,
                'subtotal' => round((float) $product->price * $newQuantity, 2),
            ]
        );

        $this->syncTotals($quote);
    }

    public function update(Product $product, int $quantity): void
    {
        $quote = $this->current();

        if (! $quote instanceof Quote) {
            return;
        }

        if ($quote->status === Quote::STATUS_ABANDONED) {
            $quote->status = Quote::STATUS_OPEN;
        }

        $item = $quote->items()->where('product_id', $product->id)->first();

        if (! $item instanceof QuoteItem) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update([
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'subtotal' => round((float) $product->price * $quantity, 2),
            ]);
        }

        $this->finishMutation($quote);
    }

    public function remove(Product $product): void
    {
        $this->update($product, 0);
    }

    public function clear(): void
    {
        $quote = $this->current();

        if ($quote instanceof Quote && $quote->status !== Quote::STATUS_CONVERTED) {
            $quote->items()->delete();
            $quote->delete();
        }

        session()->forget('quote_id');
    }

    /**
     * Marca como abandonadas las cotizaciones abiertas sin actividad reciente.
     */
    public function markAbandoned(): int
    {
        $cutoff = now()->subHours((int) config('tanish.quotes.abandon_after_hours', 24));

        return Quote::query()
            ->where('status', Quote::STATUS_OPEN)
            ->where('items_count', '>', 0)
            ->where(function ($query) use ($cutoff): void {
                $query->where('last_activity_at', '<=', $cutoff)
                    ->orWhere(function ($query) use ($cutoff): void {
                        $query->whereNull('last_activity_at')
                            ->where('updated_at', '<=', $cutoff);
                    });
            })
            ->update([
                'status' => Quote::STATUS_ABANDONED,
                'updated_at' => now(),
            ]);
    }

    private function current(): ?Quote
    {
        return $this->resolveQuote(false);
    }

    private function resolveQuote(bool $create): ?Quote
    {
        $quoteId = session('quote_id');

        if (is_numeric($quoteId)) {
            $quote = Quote::query()->find((int) $quoteId);

            if ($quote instanceof Quote && $quote->isOpen()) {
                if ($quote->user_id !== null && auth()->check() && (int) $quote->user_id !== (int) auth()->id()) {
                    session()->forget('quote_id');
                } else {
                    if ($quote->user_id === null && auth()->check()) {
                        $quote->forceFill(['user_id' => auth()->id()])->save();
                    }

                    return $quote;
                }
            } else {
                session()->forget('quote_id');
            }
        }

        if (auth()->check()) {
            $quote = Quote::query()
                ->where('user_id', auth()->id())
                ->active()
                ->where('items_count', '>', 0)
                ->latest('id')
                ->first();

            if ($quote instanceof Quote) {
                session(['quote_id' => $quote->id]);

                return $quote;
            }
        }

        $legacyQuote = $this->migrateLegacySession();

        if ($legacyQuote instanceof Quote) {
            return $legacyQuote;
        }

        if (! $create) {
            return null;
        }

        $quote = Quote::create([
            'user_id' => auth()->id(),
            'status' => Quote::STATUS_OPEN,
            'currency' => (string) config('tanish.currency', 'PEN'),
            'last_activity_at' => now(),
        ]);

        session(['quote_id' => $quote->id]);

        return $quote;
    }

    /**
     * Conserva los carritos que existían en sesión antes de persistir las cotizaciones.
     */
    private function migrateLegacySession(): ?Quote
    {
        $legacy = session('quote');

        if (! is_array($legacy) || $legacy === []) {
            return null;
        }

        $quote = Quote::create([
            'user_id' => auth()->id(),
            'status' => Quote::STATUS_OPEN,
            'currency' => (string) config('tanish.currency', 'PEN'),
            'last_activity_at' => now(),
        ]);

        foreach ($legacy as $productId => $quantity) {
            $productId = (int) $productId;
            $quantity = (int) $quantity;

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $product = Product::query()
                ->whereKey($productId)
                ->where('is_active', true)
                ->first();

            if (! $product instanceof Product) {
                continue;
            }

            $quote->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'subtotal' => round((float) $product->price * $quantity, 2),
            ]);
        }

        session()->forget('quote');

        if ($quote->items()->count() === 0) {
            $quote->delete();

            return null;
        }

        $this->syncTotals($quote);
        session(['quote_id' => $quote->id]);

        return $quote->fresh(['items.product']);
    }

    private function finishMutation(Quote $quote): void
    {
        if ($quote->items()->count() === 0) {
            if ($quote->status !== Quote::STATUS_CONVERTED) {
                $quote->delete();
            }

            session()->forget('quote_id');

            return;
        }

        $this->syncTotals($quote);
    }

    private function syncTotals(Quote $quote): void
    {
        $items = $quote->items()->with('product')->get();
        $count = 0;
        $total = 0.0;

        foreach ($items as $item) {
            if ($item->product?->is_active !== true) {
                continue;
            }

            $quantity = (int) $item->quantity;
            $unitPrice = (float) $item->product->price;
            $subtotal = round($unitPrice * $quantity, 2);

            $count += $quantity;
            $total += $subtotal;

            if ((float) $item->unit_price !== $unitPrice || (float) $item->subtotal !== $subtotal) {
                $item->forceFill([
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ])->save();
            }
        }

        $quote->forceFill([
            'items_count' => $count,
            'subtotal' => round($total, 2),
            'total' => round($total, 2),
            'last_activity_at' => now(),
        ])->save();
    }
}
