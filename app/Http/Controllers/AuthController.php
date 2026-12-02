<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credenciales)) {
            Analytic::registrar('login_failed', null, ['email' => $request->email]);

            return back()->withErrors(['email' => 'El email o la contraseña no son correctos.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $this->guardarSesion(Auth::user());
        Analytic::registrar('login');

        return redirect()->intended(route('home'))->with('status', 'Hola de nuevo, '.Auth::user()->name.'.');
    }

    public function showRegister(): View
    {
        return view('pages.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
        ]);

        try {
            $user = User::create($data);

            Auth::login($user);
            $request->session()->regenerate();
            $this->guardarSesion($user);
            Analytic::registrar('register');

            return redirect()->route('home')->with('status', 'Cuenta creada. Ya puedes adoptar piedras.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'No se ha podido crear la cuenta.')->withInput($request->except('password', 'password_confirmation'));
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Analytic::registrar('logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // Token y nombre a la sesión, como en clase
    private function guardarSesion(User $user): void
    {
        session([
            'token' => $user->token->token,
            'name' => $user->name,
        ]);
    }
}
