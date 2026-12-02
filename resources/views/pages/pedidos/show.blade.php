@extends('layouts.app')

@section('titulo', 'Pedido '.$order->code)

@section('contenido')
    <p class="migas"><a href="{{ route('pedidos') }}">Mis pedidos</a> / {{ $order->code }}</p>

    <h1>Pedido {{ $order->code }}</h1>

    @php($pasos = ['pendiente', 'preparando', 'enviado', 'entregado'])
    @if ($order->status === 'cancelado')
        <p class="aviso aviso--error">Este pedido se ha cancelado.</p>
    @else
        <ol class="seguimiento">
            @foreach ($pasos as $paso)
                <li class="{{ array_search($paso, $pasos) <= array_search($order->status, $pasos) ? 'hecho' : '' }}">
                    {{ \App\Models\Order::ESTADOS[$paso] }}
                </li>
            @endforeach
        </ol>
    @endif

    <table class="tabla">
        <thead>
            <tr>
                <th>Piedra</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        @if ($item->product)
                            <a href="{{ route('productos.show', [$item->product, 'desde' => 'pedido']) }}">{{ $item->product_name }}</a>
                        @else
                            {{ $item->product_name }}
                        @endif
                    </td>
                    <td>{{ number_format($item->price, 2, ',', '.') }} €</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price * $item->quantity, 2, ',', '.') }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="resumen">
        <p>Envío: {{ \App\Models\Order::ENVIOS[$order->shipping_method]['nombre'] ?? $order->shipping_method }}</p>
        <p>Entrega en: {{ $order->address }}, {{ $order->city }}</p>
        <p>Total: <strong>{{ number_format($order->total, 2, ',', '.') }} €</strong></p>
    </div>
@endsection
