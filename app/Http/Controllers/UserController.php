<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    public function edit(): View
    {
        return view('pages.cuenta', ['user' => Auth::user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        try {
            $cambios = array_keys(array_diff_assoc(collect($data)->except('password')->all(), $user->only(['name', 'email', 'address', 'city'])));

            $user->update($data);
            session(['name' => $user->name]);

            Analytic::registrar('account_update', null, [
                'campos' => $cambios,
                'password' => isset($data['password']),
            ]);

            return back()->with('status', 'Datos actualizados.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'No se han podido guardar los cambios.');
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['confirmar' => 'required|string']);

        $user = Auth::user();

        if (! Hash::check($request->confirmar, $user->password)) {
            return back()->withErrors(['confirmar' => 'La contraseña no es correcta.']);
        }

        try {
            // se registra antes de borrar para que quede el id en la analítica
            Analytic::registrar('account_delete', null, ['user_id' => $user->id, 'pedidos' => $user->orders()->count()]);

            Auth::logout();
            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->with('status', 'Tu cuenta se ha borrado. Las piedras te echarán de menos.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'No se ha podido borrar la cuenta.');
        }
    }
}
