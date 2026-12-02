<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Throwable;

class Analytic extends Model
{
    protected $fillable = ['key', 'user_id', 'product_id', 'session_id', 'data', 'url'];

    protected $casts = [
        'data' => 'array',
    ];

    // Claves que se registran, en el orden del recorrido de compra
    public const KEYS = [
        'search' => 'Búsqueda',
        'product_list' => 'Aparece en el listado',
        'product_view' => 'Ficha vista',
        'add_to_cart' => 'Añadido al carrito',
        'remove_from_cart' => 'Quitado del carrito',
        'checkout' => 'Entra en el checkout',
        'purchase' => 'Comprado',
        'register' => 'Registro',
        'login' => 'Login',
        'logout' => 'Logout',
        'login_failed' => 'Login fallido',
        'account_update' => 'Datos actualizados',
        'account_delete' => 'Cuenta borrada',
    ];

    public const EMBUDO = ['product_list', 'product_view', 'add_to_cart', 'checkout', 'purchase'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Guarda un evento. Si falla no tiene que romper la tienda, solo se apunta el error
    public static function registrar(string $key, ?int $productId = null, array $data = []): void
    {
        try {
            self::create([
                'key' => $key,
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'session_id' => session()->getId(),
                'data' => $data ?: null,
                'url' => request()->path(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
