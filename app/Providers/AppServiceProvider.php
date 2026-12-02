<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Si el admin entra por el login de Filament también se guarda su token en la sesión
        Event::listen(Login::class, function (Login $event) {
            if (! session()->has('token') && $event->user->token) {
                session(['token' => $event->user->token->token, 'name' => $event->user->name]);
            }
        });
    }
}
