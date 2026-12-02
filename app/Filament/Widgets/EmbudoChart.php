<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class EmbudoChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Embudo de compra';

    protected ?string $description = 'Del listado a la compra: cuántas veces pasa cada paso';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $dias = (int) ($this->pageFilters['dias'] ?? 30);

        $conteo = Analytic::where('created_at', '>=', Carbon::now()->subDays($dias)->startOfDay())
            ->whereIn('key', Analytic::EMBUDO)
            ->selectRaw('key, count(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        return [
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => collect(Analytic::EMBUDO)->map(fn ($k) => $conteo[$k] ?? 0)->all(),
                    'backgroundColor' => ['#9ca3af', '#60a5fa', '#f59e0b', '#f97316', '#16a34a'],
                    'borderRadius' => 4,
                ],
            ],
            'labels' => collect(Analytic::EMBUDO)->map(fn ($k) => Analytic::KEYS[$k])->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
        ];
    }
}
