<?php

namespace App\Filament\Resources\ExceptionLogs\Tables;

use App\Models\ExceptionLog;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ExceptionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Sin errores registrados')
            ->emptyStateDescription('Cuando algo falle en la tienda aparecerá aquí.')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->formatStateUsing(fn (string $state) => class_basename($state))
                    ->badge()
                    ->color('danger')
                    ->searchable(),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(70)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('file')
                    ->label('Archivo')
                    ->formatStateUsing(fn ($state, ExceptionLog $record) => $state.':'.$record->line)
                    ->toggleable(),
                TextColumn::make('url')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options(fn () => ExceptionLog::distinct()->pluck('type', 'type')->map(fn ($t) => class_basename($t))->all()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
