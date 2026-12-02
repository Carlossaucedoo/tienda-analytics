@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <form action="{{ route('register.store') }}" method="POST" class="formulario formulario--estrecho">
        @csrf

        <h1>Crear cuenta</h1>

        <label>
            Nombre
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        </label>
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>
            Dirección <small>(opcional, para los envíos)</small>
            <input type="text" name="address" value="{{ old('address') }}">
        </label>

        <label>
            Ciudad <small>(opcional)</small>
            <input type="text" name="city" value="{{ old('city') }}">
        </label>

        <label>
            Contraseña
            <input type="password" name="password" required>
        </label>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label>
            Repite la contraseña
            <input type="password" name="password_confirmation" required>
        </label>

        <button type="submit" class="boton">Crear cuenta</button>

        <p class="nota">¿Ya tienes cuenta? <a href="{{ route('login') }}">Entra</a></p>
    </form>
@endsection
