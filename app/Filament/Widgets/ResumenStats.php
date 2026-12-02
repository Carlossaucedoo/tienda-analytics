<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Order;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class ResumenStats extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $dias = (int) ($this->pageFilters['dias'] ?? 30);
        $desde = Carbon::now()->subDays($dias)->startOfDay();

        $eventos = Analytic::where('created_at', '>=', $desde);

        $sesiones = (clone $eventos)->distinct()->count('session_id');
        $sesionesCompra = (clone $eventos)->where('key', 'purchase')->distinct()->count('session_id');
        $vistas = (clone $eventos)->where('key', 'product_view')->count();
        $carritos = (clone $eventos)->where('key', 'add_to_cart')->count();

        $pedidos = Order::where('created_at', '>=', $desde)->where('status', '!=', 'cancelado');
        $ingresos = (clone $pedidos)->sum('total');
        $numPedidos = (clone $pedidos)->count();

        $conversion = $sesiones ? round($sesionesCompra / $sesiones * 100, 1) : 0;

        return [
            Stat::make('Sesiones', number_format($sesiones, 0, ',', '.'))
                ->description("en los últimos {$dias} días")
                ->chart($this->porDia(null, $dias, true))
                ->color('gray'),
            Stat::make('Fichas vistas', number_format($vistas, 0, ',', '.'))
                ->chart($this->porDia('product_view', $dias))
                ->color('info'),
            Stat::make('Añadidos al carrito', number_format($carritos, 0, ',', '.'))
                ->description($vistas ? round($carritos / $vistas * 100, 1).' % de las vistas' : '—')
                ->chart($this->porDia('add_to_cart', $dias))
                ->color('warning'),
            Stat::make('Pedidos', $numPedidos)
                ->description(number_format($ingresos, 2, ',', '.').' € facturados')
                ->chart($this->porDia('purchase', $dias))
                ->color('success'),
            Stat::make('Conversión', $conversion.' %')
                ->description('sesiones que acaban en compra')
                ->color($conversion >= 5 ? 'success' : 'danger'),
            Stat::make('Ticket medio', $numPedidos ? number_format($ingresos / $numPedidos, 2, ',', '.').' €' : '—')
                ->description('por pedido'),
        ];
    }

    // Cuenta por día para la mini gráfica de cada tarjeta
    private function porDia(?string $key, int $dias, bool $sesiones = false): array
    {
        $query = Analytic::where('created_at', '>=', Carbon::now()->subDays($dias)->startOfDay())
            ->when($key, fn ($q) => $q->where('key', $key))
            ->selectRaw('date(created_at) as dia, '.($sesiones ? 'count(distinct session_id)' : 'count(*)').' as total')
            ->groupBy('dia')
            ->pluck('total', 'dia');

        $datos = [];
        for ($i = $dias; $i >= 0; $i--) {
            $datos[] = $query[Carbon::now()->subDays($i)->toDateString()] ?? 0;
        }

        return $datos;
    }
}
