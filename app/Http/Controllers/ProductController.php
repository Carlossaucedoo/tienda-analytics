<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => 'nullable|string|max:100',
            'categoria' => 'nullable|string|exists:categories,slug',
            'temperamento' => ['nullable', Rule::in(array_keys(Product::TEMPERAMENTOS))],
            'min' => 'nullable|numeric|min:0',
            'max' => 'nullable|numeric|min:0',
            'peso' => 'nullable|in:bolsillo,mano,brazos',
            'stock' => 'nullable|boolean',
            'orden' => 'nullable|in:nuevas,barato,caro,ligera,pesada',
        ]);

        $query = Product::with('category')->where('active', true);

        if (! empty($filtros['q'])) {
            $q = $filtros['q'];
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('origin', 'like', "%{$q}%");
            });
        }

        if (! empty($filtros['categoria'])) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $filtros['categoria']));
        }

        if (! empty($filtros['temperamento'])) {
            $query->where('temperament', $filtros['temperamento']);
        }

        if (isset($filtros['min'])) {
            $query->where('price', '>=', $filtros['min']);
        }

        if (isset($filtros['max'])) {
            $query->where('price', '<=', $filtros['max']);
        }

        // peso en gramos
        match ($filtros['peso'] ?? null) {
            'bolsillo' => $query->where('weight', '<', 200),
            'mano' => $query->whereBetween('weight', [200, 2000]),
            'brazos' => $query->where('weight', '>', 2000),
            default => null,
        };

        if (! empty($filtros['stock'])) {
            $query->where('stock', '>', 0);
        }

        match ($filtros['orden'] ?? 'nuevas') {
            'barato' => $query->orderBy('price'),
            'caro' => $query->orderByDesc('price'),
            'ligera' => $query->orderBy('weight'),
            'pesada' => $query->orderByDesc('weight'),
            default => $query->latest(),
        };

        $productos = $query->paginate(9)->withQueryString();

        // Solo se cuenta la búsqueda si el usuario ha filtrado algo
        $usados = array_filter($filtros, fn ($v) => $v !== null && $v !== '');
        if ($usados && ! $request->has('page')) {
            Analytic::registrar('search', null, $usados + ['resultados' => $productos->total()]);
        }

        foreach ($productos as $producto) {
            Analytic::registrar('product_list', $producto->id, ['origen' => 'catalogo']);
        }

        return view('pages.productos.index', [
            'productos' => $productos,
            'categorias' => Category::orderBy('name')->get(),
            'temperamentos' => Product::TEMPERAMENTOS,
            'filtros' => $filtros,
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->active, 404);

        Analytic::registrar('product_view', $product->id, ['origen' => $request->query('desde', 'directo')]);

        $parecidas = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('active', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('pages.productos.show', compact('product', 'parecidas'));
    }
}
