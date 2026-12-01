<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class QuoteController extends Controller
{
    public function add(Request $request, Product $product): RedirectResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $quote = $this->quote();

        $key = (string) $product->id;
        $quote[$key] = ($quote[$key] ?? 0) + $quantity;

        session(['quote' => $quote]);

        return back()->with('status', 'Producto agregado a la cotización.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $quote = $this->quote();
        unset($quote[(string) $product->id]);

        session(['quote' => $quote]);

        return redirect()->route('quote.show');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('quote');

        return redirect()->route('quote.show');
    }

    public function show(): View
    {
        [$items, $total] = $this->items();

        return view('storefront.quote', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function whatsapp(): RedirectResponse
    {
        [$items, $total] = $this->items();

        $lines = ['Hola TANISH, quiero cotizar:'];

        foreach ($items as $item) {
            $lines[] = sprintf(
                '- %s x%d = %s %s',
                $item['product']->name,
                $item['quantity'],
                config('tanish.currency', 'PEN'),
                number_format($item['subtotal'], 2)
            );
        }

        if ($items->isEmpty()) {
            return redirect()->route('storefront.catalog');
        }

        $lines[] = '';
        $lines[] = 'Total: '.config('tanish.currency', 'PEN').' '.number_format($total, 2);

        $url = 'https://wa.me/'.config('tanish.whatsapp_number')
            .'?text='.rawurlencode(implode("\n", $lines));

        return redirect()->away($url);
    }

    /**
     * @return array<string, int>
     */
    private function quote(): array
    {
        /** @var array<string, int> $quote */
        $quote = session('quote', []);

        return $quote;
    }

    /**
     * @return array{0: Collection<int, array{product: Product, quantity: int, subtotal: float}>, 1: float}
     */
    private function items(): array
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
