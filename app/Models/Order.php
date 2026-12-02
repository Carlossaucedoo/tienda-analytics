<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['user_id', 'code', 'total', 'status', 'address', 'city', 'shipping_method'];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'preparando' => 'Envolviendo en musgo',
        'enviado' => 'En camino',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado',
    ];

    public const ENVIOS = [
        'carretilla' => ['nombre' => 'Carretilla (5-7 días)', 'precio' => 3.50],
        'paloma' => ['nombre' => 'Paloma mensajera, solo guijarros (2-3 días)', 'precio' => 6.00],
        'urgente' => ['nombre' => 'Mensajero urgente (24 h)', 'precio' => 9.90],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function estado(): string
    {
        return self::ESTADOS[$this->status] ?? $this->status;
    }
}
