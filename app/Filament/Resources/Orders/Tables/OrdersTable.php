<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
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
                TextColumn::make('code')
                    ->label('Código')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Cliente')
                    ->placeholder('Cuenta borrada')
                    ->searchable(),
                TextColumn::make('items_count')
                    ->label('Piedras')
                    ->counts('items'),
                TextColumn::make('total')
                    ->money('EUR')
                    ->sortable(),
                SelectColumn::make('status')
                    ->label('Estado')
                    ->options(Order::ESTADOS)
                    ->selectablePlaceholder(false),
                TextColumn::make('city')
                    ->label('Ciudad')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(Order::ESTADOS),
                SelectFilter::make('shipping_method')
                    ->label('Envío')
                    ->options(collect(Order::ENVIOS)->map(fn ($e) => $e['nombre'])->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
