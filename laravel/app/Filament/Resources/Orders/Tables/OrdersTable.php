<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')
                    ->label('Número')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('status')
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
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        Order::STATUS_PENDING => 'warning',
                        Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING => 'info',
                        Order::STATUS_COMPLETED => 'success',
                        Order::STATUS_CANCELLED, Order::STATUS_REFUNDED => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('payment_status')
                    ->label('Pago')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Order::PAYMENT_UNPAID => 'Sin pago',
                        Order::PAYMENT_PENDING => 'Pendiente',
                        Order::PAYMENT_PAID => 'Pagado',
                        Order::PAYMENT_FAILED => 'Rechazado',
                        Order::PAYMENT_REFUNDED => 'Reembolsado',
                        default => $state ?? '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        Order::PAYMENT_PAID => 'success',
                        Order::PAYMENT_PENDING => 'warning',
                        Order::PAYMENT_UNPAID, Order::PAYMENT_FAILED => 'danger',
                        Order::PAYMENT_REFUNDED => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('PEN')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Cliente')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('customer_email')
                    ->label('Correo')
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        Order::STATUS_PENDING => 'Pendiente',
                        Order::STATUS_CONFIRMED => 'Confirmado',
                        Order::STATUS_PROCESSING => 'En preparación',
                        Order::STATUS_COMPLETED => 'Completado',
                        Order::STATUS_CANCELLED => 'Cancelado',
                        Order::STATUS_REFUNDED => 'Reembolsado',
                    ]),
                SelectFilter::make('payment_status')
                    ->label('Pago')
                    ->options([
                        Order::PAYMENT_UNPAID => 'Sin pago',
                        Order::PAYMENT_PENDING => 'Pendiente',
                        Order::PAYMENT_PAID => 'Pagado',
                        Order::PAYMENT_FAILED => 'Rechazado',
                        Order::PAYMENT_REFUNDED => 'Reembolsado',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Ver'),
            ]);
    }
}
