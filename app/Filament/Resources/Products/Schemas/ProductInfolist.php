<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ficha')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')->label('Nombre'),
                        TextEntry::make('category.name')->label('Familia'),
                        TextEntry::make('temperament')
                            ->label('Temperamento')
                            ->formatStateUsing(fn (string $state) => Product::TEMPERAMENTOS[$state] ?? $state),
                        TextEntry::make('price')->label('Precio')->money('EUR'),
                        TextEntry::make('stock'),
                        TextEntry::make('weight')->label('Peso')->suffix(' g'),
                        TextEntry::make('origin')->label('Procedencia'),
                        TextEntry::make('description')->label('Descripción')->columnSpan(2),
                    ])
                    ->columnSpanFull(),
                // Recorrido de este producto: de aparecer en un listado hasta comprarse
                Section::make('Embudo de venta')
                    ->description('Cuántas veces ha pasado por cada paso')
                    ->columns(5)
                    ->schema(collect(Analytic::EMBUDO)->map(
                        fn (string $key) => TextEntry::make("embudo_{$key}")
                            ->label(Analytic::KEYS[$key])
                            ->state(fn (Product $record) => $record->analytics()->where('key', $key)->count())
                            ->size('lg')
                            ->weight('bold')
                    )->all())
                    ->columnSpanFull(),
            ]);
    }
}
