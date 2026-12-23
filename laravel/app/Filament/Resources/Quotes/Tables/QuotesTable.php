<?php

namespace App\Filament\Resources\Quotes\Tables;

use App\Models\Quote;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('last_activity_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('status')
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
                TextColumn::make('items_count')
                    ->label('Ítems')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('PEN')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Cliente')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('last_activity_at')
                    ->label('Última actividad')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('converted_at')
                    ->label('Convertida')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        Quote::STATUS_OPEN => 'Abierta',
                        Quote::STATUS_ABANDONED => 'Abandonada',
                        Quote::STATUS_CONVERTED => 'Convertida',
                        Quote::STATUS_CANCELLED => 'Cancelada',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Ver'),
                DeleteAction::make()->label('Eliminar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
