<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount([
                'analytics as vistas' => fn ($q) => $q->where('key', 'product_view'),
                'analytics as compras' => fn ($q) => $q->where('key', 'purchase'),
            ]))
            ->columns([
                ColorColumn::make('color')
                    ->label(''),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Familia')
                    ->sortable(),
                TextColumn::make('temperament')
                    ->label('Temperamento')
                    ->formatStateUsing(fn (string $state) => Product::TEMPERAMENTOS[$state] ?? $state),
                TextColumn::make('price')
                    ->label('Precio')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->sortable()
                    ->color(fn (int $state) => $state === 0 ? 'danger' : null),
                TextColumn::make('vistas')
                    ->label('Vistas')
                    ->sortable(),
                TextColumn::make('compras')
                    ->label('Compras')
                    ->sortable(),
                ToggleColumn::make('active')
                    ->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Familia')
                    ->relationship('category', 'name'),
                SelectFilter::make('temperament')
                    ->label('Temperamento')
                    ->options(Product::TEMPERAMENTOS),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
