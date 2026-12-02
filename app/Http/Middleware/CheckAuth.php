<?php

namespace App\Http\Middleware;

use App\Models\UserToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Comprueba que hay un token en la sesión y que es el del usuario logueado.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = session('token');

        if (! $token || ! Auth::check() || ! UserToken::where('token', $token)->where('user_id', Auth::id())->exists()) {
            // Para volver donde estaba después del login (si era un POST, a la página anterior)
            session()->put('url.intended', $request->isMethod('get') ? $request->fullUrl() : url()->previous());

            return redirect()->route('login')->with('error', 'Tienes que iniciar sesión para hacer eso.');
        }

        return $next($request);
    }
}
