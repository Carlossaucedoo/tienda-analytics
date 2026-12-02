@extends('layouts.app')

@section('titulo', 'Mis pedidos')

@section('contenido')
    <h1>Mis pedidos</h1>

    @if ($pedidos->isEmpty())
        <div class="vacio">
            <p>Aún no has adoptado ninguna piedra.</p>
            <a href="{{ route('productos') }}" class="boton">Ver el catálogo</a>
        </div>
    @else
        <table class="tabla">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Fecha</th>
                    <th>Productos</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pedidos as $pedido)
                    <tr>
                        <td><a href="{{ route('pedidos.show', $pedido) }}">{{ $pedido->code }}</a></td>
                        <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                        <td>{{ $pedido->items_count }}</td>
                        <td>{{ number_format($pedido->total, 2, ',', '.') }} €</td>
                        <td><span class="estado estado--{{ $pedido->status }}">{{ $pedido->estado() }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
