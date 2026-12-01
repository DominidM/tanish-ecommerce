<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Sin categoría'),
                TextInput::make('sku')
                    ->label('SKU')
                    ->maxLength(80)
                    ->unique(ignoreRecord: true),
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(180),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(200)
                    ->unique(ignoreRecord: true),
                Textarea::make('short_description')
                    ->label('Descripción corta')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(8)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Precio')
                    ->required()
                    ->numeric()
                    ->prefix('S/ ')
                    ->default(0),
                TextInput::make('compare_at_price')
                    ->label('Precio anterior')
                    ->numeric()
                    ->prefix('S/ '),
                TextInput::make('cost')
                    ->label('Costo')
                    ->numeric()
                    ->prefix('S/ '),
                Toggle::make('manage_stock')
                    ->label('Gestionar stock')
                    ->default(true),
                TextInput::make('stock_quantity')
                    ->label('Stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('stock_status')
                    ->label('Estado de stock')
                    ->options([
                        'instock' => 'En stock',
                        'outofstock' => 'Sin stock',
                        'onbackorder' => 'En espera',
                    ])
                    ->default('instock')
                    ->required(),
                TextInput::make('weight')
                    ->label('Peso')
                    ->numeric()
                    ->suffix('kg'),
                Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
                Toggle::make('is_featured')
                    ->label('Destacado')
                    ->default(false),
                TextInput::make('image_url')
                    ->label('Imagen principal (URL)')
                    ->url()
                    ->maxLength(2048),
                TextInput::make('meta_title')
                    ->label('Meta título')
                    ->maxLength(180),
                Textarea::make('meta_description')
                    ->label('Meta descripción')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('images')
                    ->relationship()
                    ->label('Galería')
                    ->schema([
                        TextInput::make('url')
                            ->label('URL de imagen')
                            ->url()
                            ->required()
                            ->maxLength(2048),
                        TextInput::make('alt')
                            ->label('Texto alternativo')
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->defaultItems(0)
                    ->collapsible(),
            ]);
    }
}
