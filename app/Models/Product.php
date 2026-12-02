<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price',
        'stock', 'weight', 'temperament', 'origin', 'color', 'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
    ];

    public const TEMPERAMENTOS = [
        'timida' => 'Tímida',
        'dramatica' => 'Dramática',
        'zen' => 'Zen',
        'gruñona' => 'Gruñona',
        'aventurera' => 'Aventurera',
        'filosofa' => 'Filósofa',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytic::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function temperamento(): string
    {
        return self::TEMPERAMENTOS[$this->temperament] ?? $this->temperament;
    }
}
