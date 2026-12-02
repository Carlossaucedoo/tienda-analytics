@extends('layouts.app')

@section('titulo', 'Sin permiso')

@section('contenido')
    <div class="vacio">
        <h1>403</h1>
        <p>{{ $exception->getMessage() ?: 'No tienes permiso para ver esto.' }}</p>
        <a href="{{ route('home') }}" class="boton">Volver al inicio</a>
    </div>
@endsection
