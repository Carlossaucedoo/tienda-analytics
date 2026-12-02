<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    public function index(): View
    {
        $pedidos = Auth::user()->orders()->withCount('items')->latest()->get();

        return view('pages.pedidos.index', compact('pedidos'));
    }

    public function show(Order $order): View
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load('items.product');

        return view('pages.pedidos.show', compact('order'));
    }

    public function checkout(): View|RedirectResponse
    {
        $lineas = Auth::user()->cart()->with('product')->get();

        if ($lineas->isEmpty()) {
            return redirect()->route('carrito')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($lineas as $linea) {
            Analytic::registrar('checkout', $linea->product_id, ['cantidad' => $linea->quantity]);
        }

        $total = $lineas->sum(fn ($linea) => $linea->subtotal());

        return view('pages.pedidos.checkout', [
            'lineas' => $lineas,
            'total' => $total,
            'envios' => Order::ENVIOS,
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'shipping_method' => ['required', Rule::in(array_keys(Order::ENVIOS))],
        ]);

        $user = Auth::user();
        $lineas = $user->cart()->with('product')->get();

        if ($lineas->isEmpty()) {
            return redirect()->route('carrito')->with('error', 'Tu carrito está vacío.');
        }

        // La paloma no puede con más de 200 g
        if ($data['shipping_method'] === 'paloma' && $lineas->contains(fn ($l) => $l->product->weight * $l->quantity > 200)) {
            return back()->withInput()->with('error', 'La paloma no puede con tanto peso. Elige otro envío.');
        }

        try {
            $order = DB::transaction(function () use ($user, $lineas, $data) {
                $envio = Order::ENVIOS[$data['shipping_method']]['precio'];

                $order = $user->orders()->create($data + [
                    'code' => 'PDR-'.strtoupper(Str::random(6)),
                    'total' => $lineas->sum(fn ($l) => $l->subtotal()) + $envio,
                    'status' => 'pendiente',
                ]);

                foreach ($lineas as $linea) {
                    $producto = $linea->product;

                    if (! $producto->active) {
                        throw new RuntimeException("{$producto->name} ya no está a la venta");
                    }

                    // Se resta solo si queda stock, así dos compras a la vez no pueden vender la misma piedra
                    $restado = Product::whereKey($producto->id)
                        ->where('stock', '>=', $linea->quantity)
                        ->decrement('stock', $linea->quantity);

                    if (! $restado) {
                        throw new RuntimeException("Sin stock suficiente de {$producto->name}");
                    }

                    $order->items()->create([
                        'product_id' => $producto->id,
                        'product_name' => $producto->name,
                        'price' => $producto->price,
                        'quantity' => $linea->quantity,
                    ]);
                }

                $user->cart()->delete();

                return $order;
            });

            foreach ($order->items as $item) {
                Analytic::registrar('purchase', $item->product_id, [
                    'pedido' => $order->code,
                    'cantidad' => $item->quantity,
                    'importe' => $item->price * $item->quantity,
                ]);
            }

            return redirect()->route('pedidos.show', $order)->with('status', "Pedido {$order->code} confirmado. Tus piedras ya saben que van a tu casa.");
        } catch (Throwable $e) {
            report($e);

            $motivo = $e instanceof RuntimeException ? $e->getMessage() : 'inténtalo otra vez en un rato';

            return back()->withInput()->with('error', "No se ha podido completar el pedido ({$motivo}).");
        }
    }
}
