<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    // Desde el panel solo se cambia el estado del envío y la dirección
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Código')
                    ->disabled(),
                Select::make('status')
                    ->label('Estado del envío')
                    ->options(Order::ESTADOS)
                    ->required(),
                TextInput::make('address')
                    ->label('Dirección')
                    ->required(),
                TextInput::make('city')
                    ->label('Ciudad')
                    ->required(),
            ]);
    }
}
