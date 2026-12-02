<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Nombre'),
                TextEntry::make('email'),
                TextEntry::make('address')->label('Dirección')->placeholder('—'),
                TextEntry::make('city')->label('Ciudad')->placeholder('—'),
                IconEntry::make('is_admin')->label('Administrador')->boolean(),
                TextEntry::make('created_at')->label('Alta')->dateTime('d/m/Y H:i'),
                TextEntry::make('orders_count')->label('Pedidos')->state(fn ($record) => $record->orders()->count()),
                TextEntry::make('analytics_count')->label('Eventos registrados')->state(fn ($record) => $record->analytics()->count()),
            ]);
    }
}
