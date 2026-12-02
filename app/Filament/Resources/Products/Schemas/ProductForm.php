<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('category_id')
                    ->label('Familia')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('temperament')
                    ->label('Temperamento')
                    ->options(Product::TEMPERAMENTOS)
                    ->required(),
                Textarea::make('description')
                    ->label('Descripción')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Precio')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->suffix('€'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(1),
                TextInput::make('weight')
                    ->label('Peso')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->suffix('g'),
                TextInput::make('origin')
                    ->label('Procedencia')
                    ->required(),
                ColorPicker::make('color')
                    ->required()
                    ->default('#8a8580'),
                Toggle::make('active')
                    ->label('Visible en la tienda')
                    ->default(true),
            ]);
    }
}
