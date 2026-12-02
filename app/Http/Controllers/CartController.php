<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class CartController extends Controller
{
    public function index(): View
    {
        $lineas = Auth::user()->cart()->with('product.category')->get();
        $total = $lineas->sum(fn ($linea) => $linea->subtotal());

        return view('pages.carrito', compact('lineas', 'total'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->active, 404);

        $request->validate(['quantity' => 'nullable|integer|min:1|max:20']);
        $cantidad = (int) $request->input('quantity', 1);

        try {
            $linea = Cart::firstOrNew([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);

            $nueva = ($linea->exists ? $linea->quantity : 0) + $cantidad;

            if ($nueva > $product->stock) {
                return back()->with('error', "Solo quedan {$product->stock} unidades de {$product->name}.");
            }

            $linea->quantity = $nueva;
            $linea->save();

            Analytic::registrar('add_to_cart', $product->id, ['cantidad' => $cantidad, 'precio' => $product->price]);

            return back()->with('status', "{$product->name} ya está en tu carrito.");
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'No se ha podido añadir al carrito.');
        }
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $data = $request->validate(['quantity' => 'required|integer|min:1|max:20']);

        if ($data['quantity'] > $cart->product->stock) {
            return back()->with('error', "Solo quedan {$cart->product->stock} unidades.");
        }

        $antes = $cart->quantity;
        $cart->update($data);

        if ($data['quantity'] > $antes) {
            Analytic::registrar('add_to_cart', $cart->product_id, ['cantidad' => $data['quantity'] - $antes, 'desde' => 'carrito']);
        } elseif ($data['quantity'] < $antes) {
            Analytic::registrar('remove_from_cart', $cart->product_id, ['cantidad' => $antes - $data['quantity']]);
        }

        return back();
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        Analytic::registrar('remove_from_cart', $cart->product_id, ['cantidad' => $cart->quantity]);
        $cart->delete();

        return back()->with('status', 'Producto quitado del carrito.');
    }
}
