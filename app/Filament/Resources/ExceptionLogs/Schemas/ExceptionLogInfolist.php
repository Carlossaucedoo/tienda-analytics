<?php

namespace App\Filament\Resources\ExceptionLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type')->label('Tipo'),
                TextEntry::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s'),
                TextEntry::make('message')->label('Mensaje')->columnSpanFull(),
                TextEntry::make('file')->label('Archivo')->placeholder('—'),
                TextEntry::make('line')->label('Línea')->placeholder('—'),
                TextEntry::make('method')->label('Método')->placeholder('—'),
                TextEntry::make('url')->placeholder('—'),
                TextEntry::make('user.name')->label('Usuario')->placeholder('—'),
                TextEntry::make('trace')
                    ->label('Traza')
                    ->fontFamily('mono')
                    ->size('xs')
                    ->formatStateUsing(fn (?string $state) => nl2br(e($state)))
                    ->html()
                    ->columnSpanFull(),
            ]);
    }
}
