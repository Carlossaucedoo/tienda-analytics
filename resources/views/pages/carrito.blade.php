@extends('layouts.app')

@section('titulo', 'Carrito')

@section('contenido')
    <h1>Tu carrito</h1>

    @if ($lineas->isEmpty())
        <div class="vacio">
            <p>No hay ninguna piedra en tu carrito todavía.</p>
            <a href="{{ route('productos') }}" class="boton">Ir al catálogo</a>
        </div>
    @else
        <div class="tabla-carrito">
            @foreach ($lineas as $linea)
                <div class="linea">
                    <div class="linea__foto">
                        @include('partials.piedra', ['producto' => $linea->product, 'tamano' => 'piedra--mini'])
                    </div>
                    <div class="linea__nombre">
                        <a href="{{ route('productos.show', [$linea->product, 'desde' => 'carrito']) }}">{{ $linea->product->name }}</a>
                        <small>{{ number_format($linea->product->price, 2, ',', '.') }} € / ud.</small>
                    </div>
                    <form action="{{ route('carrito.update', $linea) }}" method="POST" class="linea__cantidad">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $linea->quantity }}" min="1" max="{{ min($linea->product->stock, 20) }}">
                        <button type="submit" class="boton boton--claro boton--pequeno">Cambiar</button>
                    </form>
                    <strong class="linea__subtotal">{{ number_format($linea->subtotal(), 2, ',', '.') }} €</strong>
                    <form action="{{ route('carrito.destroy', $linea) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="quitar" title="Quitar">×</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="resumen">
            <p>Total (sin envío): <strong>{{ number_format($total, 2, ',', '.') }} €</strong></p>
            <a href="{{ route('checkout') }}" class="boton">Tramitar pedido</a>
        </div>
    @endif
@endsection
