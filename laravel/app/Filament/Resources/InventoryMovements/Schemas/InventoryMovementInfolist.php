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
                    ->placeholder('Producto eliminado'),
                TextEntry::make('movement_type')
                    ->label('Tipo'),
                TextEntry::make('quantity_change')
                    ->label('Cambio')
                    ->numeric(),
                TextEntry::make('stock_before')
                    ->label('Stock antes')
                    ->numeric(),
                TextEntry::make('stock_after')
                    ->label('Stock después')
                    ->numeric(),
                TextEntry::make('reason')
                    ->label('Motivo')
                    ->columnSpanFull(),
                TextEntry::make('user.name')
                    ->label('Usuario')
                    ->placeholder('-'),
                TextEntry::make('source')
                    ->label('Origen'),
                TextEntry::make('reference')
                    ->label('Referencia')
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
