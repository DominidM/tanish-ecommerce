<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\QuoteService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function __construct(private readonly QuoteService $quote) {}

    public function add(Request $request, Product $product): RedirectResponse
    {
        $this->quote->add($product, max(1, (int) $request->input('quantity', 1)));

        return back()->with('open_cart', true);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->quote->update($product, (int) $request->input('quantity', 1));

        return redirect()->route('quote.show');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->quote->remove($product);

        return redirect()->route('quote.show');
    }

    public function clear(): RedirectResponse
    {
        $this->quote->clear();

        return redirect()->route('quote.show');
    }

    public function show(): View
    {
        [$items, $total] = $this->quote->items();

        return view('storefront.quote', [
            'quoteItems' => $items,
            'quoteTotal' => $total,
        ]);
    }

    public function whatsapp(): RedirectResponse
    {
        [$items, $total] = $this->quote->items();

        $symbol = (string) config('tanish.currency_symbol', 'S/');

        $lines = ['Hola TANISH, quiero cotizar:'];

        foreach ($items as $item) {
            $lines[] = sprintf(
                '- %s x%d = %s %s',
                $item['product']->name,
                $item['quantity'],
                $symbol,
                number_format($item['subtotal'], 2)
            );
        }

        if ($items->isEmpty()) {
            return redirect()->route('storefront.catalog');
        }

        $lines[] = '';
        $lines[] = 'Total: '.$symbol.' '.number_format($total, 2);

        $url = 'https://wa.me/'.config('tanish.whatsapp_number')
            .'?text='.rawurlencode(implode("\n", $lines));

        return redirect()->away($url);
    }
}
