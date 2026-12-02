<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class EventosPorDiaChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Actividad por día';

    protected static ?int $sort = 3;

    protected ?string $maxHeight = '300px';

    private const SERIES = [
        'product_view' => '#60a5fa',
        'add_to_cart' => '#f59e0b',
        'purchase' => '#16a34a',
    ];

    protected function getData(): array
    {
        $dias = (int) ($this->pageFilters['dias'] ?? 30);

        $filas = Analytic::where('created_at', '>=', Carbon::now()->subDays($dias)->startOfDay())
            ->whereIn('key', array_keys(self::SERIES))
            ->selectRaw('key, date(created_at) as dia, count(*) as total')
            ->groupBy('key', 'dia')
            ->get()
            ->groupBy('key');

        $fechas = collect(range($dias, 0))->map(fn ($i) => Carbon::now()->subDays($i)->toDateString());

        $datasets = [];
        foreach (self::SERIES as $key => $color) {
            $porDia = ($filas[$key] ?? collect())->pluck('total', 'dia');

            $datasets[] = [
                'label' => Analytic::KEYS[$key],
                'data' => $fechas->map(fn ($f) => $porDia[$f] ?? 0)->all(),
                'borderColor' => $color,
                'backgroundColor' => $color,
                'tension' => 0.3,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $fechas->map(fn ($f) => Carbon::parse($f)->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
