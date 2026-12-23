<?php

namespace App\Filament\Widgets;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $products = Product::query()->where('is_active', true)->count();

        $stock = Product::query()
            ->where('is_active', true)
            ->where('manage_stock', true)
            ->selectRaw('SUM(CASE WHEN stock_quantity > 0 AND stock_quantity <= 5 THEN 1 ELSE 0 END) AS low_stock')
            ->selectRaw('SUM(CASE WHEN stock_quantity <= 0 THEN 1 ELSE 0 END) AS out_of_stock')
            ->first();

        $lowStock = (int) ($stock->low_stock ?? 0);
        $outOfStock = (int) ($stock->out_of_stock ?? 0);

        $quotes = Quote::query()
            ->whereIn('status', [Quote::STATUS_OPEN, Quote::STATUS_ABANDONED])
            ->where('items_count', '>', 0)
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS open_count', [Quote::STATUS_OPEN])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS abandoned_count', [Quote::STATUS_ABANDONED])
            ->first();

        $openQuotes = (int) ($quotes->open_count ?? 0);
        $abandonedQuotes = (int) ($quotes->abandoned_count ?? 0);

        $ordersToday = Order::query()->whereDate('created_at', today())->count();

        $movementsToday = InventoryMovement::query()
            ->whereDate('created_at', today())
            ->count();

        return [
            Stat::make('Productos activos', (string) $products)
                ->description('Catálogo nativo de Laravel')
                ->color('info'),
            Stat::make('Stock bajo', (string) $lowStock)
                ->description("{$outOfStock} sin stock")
                ->color($lowStock > 0 ? 'warning' : 'success'),
            Stat::make('Cotizaciones abiertas', (string) $openQuotes)
                ->description("{$abandonedQuotes} abandonadas")
                ->color($abandonedQuotes > 0 ? 'warning' : 'success'),
            Stat::make('Pedidos de hoy', (string) $ordersToday)
                ->description('Pedidos registrados en Laravel')
                ->color('primary'),
            Stat::make('Movimientos de hoy', (string) $movementsToday)
                ->description('Kardex del servicio Laravel')
                ->color('success'),
        ];
    }
}
