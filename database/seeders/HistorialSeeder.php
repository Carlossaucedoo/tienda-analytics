<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

// Simula un mes de visitas para que el panel de analíticas tenga datos que enseñar
class HistorialSeeder extends Seeder
{
    private array $filas = [];

    public function run(): void
    {
        $productos = Product::all();
        $clientes = User::where('is_admin', false)->get();
        $busquedas = ['meteorito', 'pequeña', 'volcan', 'negra', 'rio', 'regalo', 'abuela', 'barata', 'brilla', 'granito'];

        for ($i = 0; $i < 350; $i++) {
            $fecha = Carbon::now()->subDays(rand(0, 29))->setTime(rand(9, 23), rand(0, 59));
            $sesion = Str::random(40);
            $cliente = rand(1, 100) <= 60 ? $clientes->random() : null;

            if (rand(1, 100) <= 35) {
                $this->evento('search', $fecha, $sesion, $cliente, null, ['q' => $busquedas[array_rand($busquedas)], 'resultados' => rand(0, 9)]);
            }

            $vistos = $productos->random(rand(4, 9));

            foreach ($vistos as $producto) {
                $this->evento('product_list', $fecha, $sesion, $cliente, $producto, ['origen' => rand(0, 1) ? 'catalogo' : 'home']);
            }

            $carrito = [];

            foreach ($vistos as $producto) {
                // las caras se miran mucho y se compran menos
                $interes = $producto->price > 50 ? 35 : 22;

                if (rand(1, 100) > $interes) {
                    continue;
                }

                $momento = $fecha->copy()->addMinutes(rand(1, 5));
                $this->evento('product_view', $momento, $sesion, $cliente, $producto, ['origen' => ['catalogo', 'home', 'relacionadas', 'directo'][rand(0, 3)]]);

                $probCarrito = $producto->price > 50 ? 15 : 35;

                if ($cliente && $producto->stock > 0 && rand(1, 100) <= $probCarrito) {
                    $cantidad = rand(1, 2);
                    $this->evento('add_to_cart', $momento->copy()->addMinutes(2), $sesion, $cliente, $producto, ['cantidad' => $cantidad, 'precio' => $producto->price]);

                    if (rand(1, 100) <= 20) {
                        $this->evento('remove_from_cart', $momento->copy()->addMinutes(6), $sesion, $cliente, $producto, ['cantidad' => $cantidad]);
                    } else {
                        $carrito[] = [$producto, $cantidad];
                    }
                }
            }

            if ($carrito && rand(1, 100) <= 65) {
                $momento = $fecha->copy()->addMinutes(15);

                foreach ($carrito as [$producto, $cantidad]) {
                    $this->evento('checkout', $momento, $sesion, $cliente, $producto, ['cantidad' => $cantidad]);
                }

                if (rand(1, 100) <= 70) {
                    $this->comprar($cliente, $carrito, $momento->copy()->addMinutes(3), $sesion);
                }
            }
        }

        foreach (array_chunk($this->filas, 500) as $lote) {
            Analytic::insert($lote);
        }
    }

    private function comprar(User $cliente, array $carrito, Carbon $fecha, string $sesion): void
    {
        $envio = array_rand(Order::ENVIOS);
        $dias = $fecha->diffInDays(now());

        $estado = match (true) {
            rand(1, 100) <= 5 => 'cancelado',
            $dias > 7 => 'entregado',
            $dias > 3 => 'enviado',
            $dias > 1 => 'preparando',
            default => 'pendiente',
        };

        $order = Order::create([
            'user_id' => $cliente->id,
            'code' => 'PDR-'.strtoupper(Str::random(6)),
            'total' => collect($carrito)->sum(fn ($l) => $l[0]->price * $l[1]) + Order::ENVIOS[$envio]['precio'],
            'status' => $estado,
            'address' => $cliente->address ?? 'Calle Falsa 123',
            'city' => $cliente->city ?? 'Madrid',
            'shipping_method' => $envio,
        ]);
        $order->created_at = $fecha;
        $order->updated_at = $fecha;
        $order->save();

        foreach ($carrito as [$producto, $cantidad]) {
            $order->items()->create([
                'product_id' => $producto->id,
                'product_name' => $producto->name,
                'price' => $producto->price,
                'quantity' => $cantidad,
            ]);

            $this->evento('purchase', $fecha, $sesion, $cliente, $producto, [
                'pedido' => $order->code,
                'cantidad' => $cantidad,
                'importe' => $producto->price * $cantidad,
            ]);
        }
    }

    private function evento(string $key, Carbon $fecha, string $sesion, ?User $user, ?Product $producto, array $data): void
    {
        $this->filas[] = [
            'key' => $key,
            'user_id' => $user?->id,
            'product_id' => $producto?->id,
            'session_id' => $sesion,
            'data' => json_encode($data),
            'url' => $producto ? 'piedras/'.$producto->slug : 'piedras',
            'created_at' => $fecha,
            'updated_at' => $fecha,
        ];
    }
}
