@extends('layouts.app')

@section('titulo', 'Mi cuenta')

@section('contenido')
    <h1>Mi cuenta</h1>

    <div class="cuenta">
        <form action="{{ route('cuenta.update') }}" method="POST" class="formulario">
            @csrf
            @method('PUT')

            <h2>Tus datos</h2>

            <label>
                Nombre
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </label>
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label>
                Email
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </label>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label>
                Dirección
                <input type="text" name="address" value="{{ old('address', $user->address) }}">
            </label>

            <label>
                Ciudad
                <input type="text" name="city" value="{{ old('city', $user->city) }}">
            </label>

            <h2>Cambiar contraseña</h2>
            <p class="nota">Déjalo en blanco si no la quieres cambiar.</p>

            <label>
                Nueva contraseña
                <input type="password" name="password" autocomplete="new-password">
            </label>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label>
                Repite la contraseña
                <input type="password" name="password_confirmation" autocomplete="new-password">
            </label>

            <button type="submit" class="boton">Guardar cambios</button>
        </form>

        <form action="{{ route('cuenta.destroy') }}" method="POST" class="formulario formulario--peligro">
            @csrf
            @method('DELETE')

            <h2>Borrar cuenta</h2>
            <p>Se borran tus datos y tu carrito. Los pedidos ya hechos se quedan para el registro de la tienda.</p>

            <label>
                Escribe tu contraseña para confirmar
                <input type="password" name="confirmar" required>
            </label>
            @error('confirmar') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" class="boton boton--peligro">Borrar mi cuenta</button>
        </form>
    </div>
@endsection
