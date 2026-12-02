<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ExceptionLog extends Model
{
    protected $fillable = ['type', 'message', 'file', 'line', 'url', 'method', 'user_id', 'trace'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function guardar(Throwable $e): void
    {
        try {
            self::create([
                'type' => get_class($e),
                'message' => $e->getMessage() ?: '(sin mensaje)',
                'file' => str_replace(base_path().'/', '', $e->getFile()),
                'line' => $e->getLine(),
                'url' => app()->runningInConsole() ? 'consola' : request()->fullUrl(),
                'method' => app()->runningInConsole() ? null : request()->method(),
                'user_id' => Auth::id(),
                'trace' => substr($e->getTraceAsString(), 0, 5000),
            ]);
        } catch (Throwable) {
            // si no se puede guardar (por ejemplo, sin base de datos) se queda solo en el log
        }
    }
}
