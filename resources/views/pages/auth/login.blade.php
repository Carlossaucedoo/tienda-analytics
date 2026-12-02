@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
    <form action="{{ route('login.store') }}" method="POST" class="formulario formulario--estrecho">
        @csrf

        <h1>Entrar</h1>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>
            Contraseña
            <input type="password" name="password" required>
        </label>

        <button type="submit" class="boton">Entrar</button>

        <p class="nota">¿No tienes cuenta? <a href="{{ route('register') }}">Crea una</a></p>
    </form>
@endsection
