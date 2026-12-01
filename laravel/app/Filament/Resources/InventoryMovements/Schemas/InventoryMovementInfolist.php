<?php

namespace App\Filament\Resources\InventoryMovements\Schemas;

use App\Filament\Support\JsonEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InventoryMovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('product.name')
                    ->label('Producto')
                    ->placeholder('Producto no sincronizado'),
                TextEntry::make('woo_product_id')
                    ->label('Woo ID (histórico)')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('movement_type'),
                TextEntry::make('quantity_change')
                    ->numeric(),
                TextEntry::make('stock_before')
                    ->numeric(),
                TextEntry::make('stock_after')
                    ->numeric(),
                TextEntry::make('reason')
                    ->columnSpanFull(),
                TextEntry::make('user.name')
                    ->label('Usuario')
                    ->placeholder('-'),
                TextEntry::make('source'),
                TextEntry::make('reference')
                    ->placeholder('-'),
                JsonEntry::make('metadata', 'Metadata'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
