<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('number')
                    ->label('Número'),
                TextEntry::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Order::STATUS_PENDING => 'Pendiente',
                        Order::STATUS_CONFIRMED => 'Confirmado',
                        Order::STATUS_PROCESSING => 'En preparación',
                        Order::STATUS_COMPLETED => 'Completado',
                        Order::STATUS_CANCELLED => 'Cancelado',
                        Order::STATUS_REFUNDED => 'Reembolsado',
                        default => $state ?? '-',
                    }),
                TextEntry::make('payment_status')
                    ->label('Pago')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Order::PAYMENT_UNPAID => 'Sin pago',
                        Order::PAYMENT_PENDING => 'Pendiente',
                        Order::PAYMENT_PAID => 'Pagado',
                        Order::PAYMENT_FAILED => 'Rechazado',
                        Order::PAYMENT_REFUNDED => 'Reembolsado',
                        default => $state ?? '-',
                    }),
                TextEntry::make('total')
                    ->label('Total')
                    ->money('PEN'),
                TextEntry::make('subtotal')
                    ->label('Subtotal')
                    ->money('PEN'),
                TextEntry::make('discount_total')
                    ->label('Descuento')
                    ->money('PEN'),
                TextEntry::make('tax_total')
                    ->label('Impuestos')
                    ->money('PEN'),
                TextEntry::make('currency')
                    ->label('Moneda'),
                TextEntry::make('customer_name')
                    ->label('Cliente')
                    ->placeholder('-'),
                TextEntry::make('customer_email')
                    ->label('Correo')
                    ->placeholder('-'),
                TextEntry::make('customer_phone')
                    ->label('Teléfono')
                    ->placeholder('-'),
                TextEntry::make('customer_document_type')
                    ->label('Documento')
                    ->formatStateUsing(fn (?string $state, Order $record): string => trim(($state ?? '').' '.($record->customer_document_number ?? '')) ?: '-'),
                TextEntry::make('shipping_address')
                    ->label('Dirección')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('notes')
                    ->label('Notas')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('confirmed_at')
                    ->label('Confirmado')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
                TextEntry::make('paid_at')
                    ->label('Pagado')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
                RepeatableEntry::make('items')
                    ->label('Productos')
                    ->schema([
                        TextEntry::make('product_name')
                            ->label('Producto'),
                        TextEntry::make('product_sku')
                            ->label('SKU')
                            ->placeholder('-'),
                        TextEntry::make('quantity')
                            ->label('Cantidad'),
                        TextEntry::make('unit_price')
                            ->label('Precio unitario')
                            ->money('PEN'),
                        TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->money('PEN'),
                    ])
                    ->columns(5)
                    ->columnSpanFull(),
                RepeatableEntry::make('payments')
                    ->label('Pagos')
                    ->schema([
                        TextEntry::make('provider')
                            ->label('Proveedor'),
                        TextEntry::make('provider_reference')
                            ->label('Referencia')
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Estado'),
                        TextEntry::make('amount')
                            ->label('Monto')
                            ->money('PEN'),
                        TextEntry::make('paid_at')
                            ->label('Fecha de pago')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(5)
                    ->columnSpanFull(),
                RepeatableEntry::make('invoices')
                    ->label('Comprobantes')
                    ->schema([
                        TextEntry::make('document_type')
                            ->label('Tipo'),
                        TextEntry::make('series')
                            ->label('Serie')
                            ->placeholder('-'),
                        TextEntry::make('number')
                            ->label('Número')
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Estado'),
                        TextEntry::make('total')
                            ->label('Total')
                            ->money('PEN'),
                    ])
                    ->columns(5)
                    ->columnSpanFull(),
            ]);
    }
}
