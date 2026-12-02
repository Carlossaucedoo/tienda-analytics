<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Carbon;

class EmbudoProductosTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Embudo por producto';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $desde = Carbon::now()->subDays((int) ($this->pageFilters['dias'] ?? 30))->startOfDay();

        $contar = fn (string $key) => fn ($q) => $q->where('key', $key)->where('created_at', '>=', $desde);

        return $table
            ->query(
                Product::query()->withCount([
                    'analytics as listados' => $contar('product_list'),
                    'analytics as vistas' => $contar('product_view'),
                    'analytics as carritos' => $contar('add_to_cart'),
                    'analytics as quitados' => $contar('remove_from_cart'),
                    'analytics as checkouts' => $contar('checkout'),
                    'analytics as compras' => $contar('purchase'),
                ])
            )
            ->defaultSort('vistas', 'desc')
            ->paginated([10, 25])
            ->recordUrl(fn (Product $record) => ProductResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('name')->label('Piedra')->searchable(),
                TextColumn::make('listados')->label('En listado')->sortable(),
                TextColumn::make('vistas')->label('Vistas')->sortable(),
                TextColumn::make('carritos')->label('Al carrito')->sortable(),
                TextColumn::make('quitados')->label('Quitados')->sortable()->color('danger'),
                TextColumn::make('checkouts')->label('Checkout')->sortable(),
                TextColumn::make('compras')->label('Compras')->sortable()->color('success')->weight('bold'),
                TextColumn::make('ratio')
                    ->label('Vista → compra')
                    ->state(fn (Product $record) => $record->vistas ? round($record->compras / $record->vistas * 100, 1).' %' : '—'),
            ]);
    }
}
