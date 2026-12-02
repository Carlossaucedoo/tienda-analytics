<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $destacados = Product::with('category')->where('active', true)->where('stock', '>', 0)->inRandomOrder()->take(4)->get();
        $categorias = Category::withCount('products')->get();

        foreach ($destacados as $producto) {
            Analytic::registrar('product_list', $producto->id, ['origen' => 'home']);
        }

        return view('pages.home', compact('destacados', 'categorias'));
    }
}
