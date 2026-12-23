<?php

namespace App\Filament\Resources\Quotes\Schemas;

use App\Models\Quote;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class QuoteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Quote::STATUS_OPEN => 'Abierta',
                        Quote::STATUS_ABANDONED => 'Abandonada',
                        Quote::STATUS_CONVERTED => 'Convertida',
                        Quote::STATUS_CANCELLED => 'Cancelada',
                        default => $state ?? '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        Quote::STATUS_OPEN => 'info',
                        Quote::STATUS_ABANDONED => 'warning',
                        Quote::STATUS_CONVERTED => 'success',
                        Quote::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    }),
                TextEntry::make('user.name')
                    ->label('Cliente')
                    ->placeholder('Invitado'),
                TextEntry::make('user.email')
                    ->label('Correo del cliente')
                    ->placeholder('-'),
                TextEntry::make('items_count')
                    ->label('Ítems'),
                TextEntry::make('currency')
                    ->label('Moneda'),
                TextEntry::make('subtotal')
                    ->label('Subtotal')
                    ->money('PEN'),
                TextEntry::make('total')
                    ->label('Total')
                    ->money('PEN'),
                TextEntry::make('last_activity_at')
                    ->label('Última actividad')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
                TextEntry::make('converted_at')
                    ->label('Convertida')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y H:i'),
                RepeatableEntry::make('items')
                    ->label('Productos')
                    ->schema([
                        TextEntry::make('product.name')
                            ->label('Producto'),
                        TextEntry::make('quantity')
                            ->label('Cantidad'),
                        TextEntry::make('unit_price')
                            ->label('Precio unitario')
                            ->money('PEN'),
                        TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->money('PEN'),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
