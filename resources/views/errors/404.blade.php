@extends('layouts.app')

@section('titulo', 'No encontrado')

@section('contenido')
    <div class="vacio">
        <h1>404</h1>
        <p>Aquí no hay ninguna piedra. Igual se ha escondido.</p>
        <a href="{{ route('home') }}" class="boton">Volver al inicio</a>
    </div>
@endsection
