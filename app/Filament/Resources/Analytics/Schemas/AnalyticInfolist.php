<?php

namespace App\Filament\Resources\Analytics\Schemas;

use App\Models\Analytic;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('key')
                    ->label('Evento')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => (Analytic::KEYS[$state] ?? $state)." ({$state})"),
                TextEntry::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s'),
                TextEntry::make('product.name')
                    ->label('Producto')
                    ->placeholder('—'),
                TextEntry::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Anónimo'),
                TextEntry::make('session_id')
                    ->label('Sesión')
                    ->placeholder('—'),
                TextEntry::make('url')
                    ->placeholder('—'),
                KeyValueEntry::make('data')
                    ->label('Datos del evento')
                    ->keyLabel('Campo')
                    ->valueLabel('Valor')
                    ->getStateUsing(fn (Analytic $record) => collect($record->data)->map(fn ($v) => is_array($v) ? implode(', ', $v) : (string) $v)->all())
                    ->columnSpanFull(),
            ]);
    }
}
