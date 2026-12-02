<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pedido')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('code')->label('Código'),
                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => Order::ESTADOS[$state] ?? $state),
                        TextEntry::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i'),
                        TextEntry::make('user.name')->label('Cliente')->placeholder('Cuenta borrada'),
                        TextEntry::make('shipping_method')
                            ->label('Envío')
                            ->formatStateUsing(fn (string $state) => Order::ENVIOS[$state]['nombre'] ?? $state),
                        TextEntry::make('total')->money('EUR'),
                        TextEntry::make('address')->label('Dirección'),
                        TextEntry::make('city')->label('Ciudad'),
                    ])
                    ->columnSpanFull(),
                RepeatableEntry::make('items')
                    ->label('Productos')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('product_name')->label('Piedra'),
                        TextEntry::make('quantity')->label('Cantidad'),
                        TextEntry::make('price')->label('Precio')->money('EUR'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
