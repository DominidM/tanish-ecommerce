<?php

namespace App\Filament\Resources\FormSubmissions\Schemas;

use App\Filament\Support\JsonEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FormSubmissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'contacto' => 'Contacto',
                        'reclamo' => 'Reclamo',
                        default => $state ?? '-',
                    }),
                TextEntry::make('reference')
                    ->label('Referencia')
                    ->placeholder('-'),
                TextEntry::make('name')
                    ->label('Nombre'),
                TextEntry::make('email')
                    ->label('Correo'),
                TextEntry::make('phone')
                    ->label('Teléfono')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i'),
                JsonEntry::make('payload', 'Detalle')
                    ->columnSpanFull(),
            ]);
    }
}
