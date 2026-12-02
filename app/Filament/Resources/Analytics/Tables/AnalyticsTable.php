<?php

namespace App\Filament\Resources\Analytics\Tables;

use App\Models\Analytic;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Evento')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Analytic::KEYS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'purchase' => 'success',
                        'add_to_cart', 'checkout' => 'warning',
                        'remove_from_cart', 'login_failed', 'account_delete' => 'danger',
                        'product_view' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Anónimo')
                    ->searchable(),
                TextColumn::make('data')
                    ->label('Datos')
                    ->getStateUsing(fn (Analytic $record) => collect($record->data)->map(fn ($v, $k) => $k.': '.(is_array($v) ? implode(', ', $v) : $v))->implode(' · ') ?: null)
                    ->limit(60)
                    ->placeholder('—'),
                TextColumn::make('session_id')
                    ->label('Sesión')
                    ->limit(10)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('url')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Evento')
                    ->options(Analytic::KEYS)
                    ->multiple(),
                SelectFilter::make('product')
                    ->label('Producto')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('user')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable(),
                TernaryFilter::make('anonimo')
                    ->label('Tipo de visitante')
                    ->placeholder('Todos')
                    ->trueLabel('Solo anónimos')
                    ->falseLabel('Solo registrados')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNull('user_id'),
                        false: fn (Builder $q) => $q->whereNotNull('user_id'),
                    ),
                Filter::make('fecha')
                    ->schema([
                        DatePicker::make('desde'),
                        DatePicker::make('hasta'),
                    ])
                    ->query(fn (Builder $q, array $data) => $q
                        ->when($data['desde'], fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['hasta'], fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
