@extends('layouts.app')

@section('titulo', 'Finalizar compra')

@section('contenido')
    <h1>Finalizar compra</h1>

    <div class="checkout">
        <form action="{{ route('checkout.store') }}" method="POST" class="formulario">
            @csrf

            <h2>Dirección de entrega</h2>

            <label>
                Dirección
                <input type="text" name="address" value="{{ old('address', $user->address) }}" required>
            </label>
            @error('address') <p class="error">{{ $message }}</p> @enderror

            <label>
                Ciudad
                <input type="text" name="city" value="{{ old('city', $user->city) }}" required>
            </label>
            @error('city') <p class="error">{{ $message }}</p> @enderror

            <h2>Envío</h2>

            @foreach ($envios as $clave => $envio)
                <label class="opcion">
                    <input type="radio" name="shipping_method" value="{{ $clave }}" @checked(old('shipping_method', 'carretilla') === $clave)>
                    <span>{{ $envio['nombre'] }}</span>
                    <strong>{{ number_format($envio['precio'], 2, ',', '.') }} €</strong>
                </label>
            @endforeach
            @error('shipping_method') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" class="boton">Confirmar pedido</button>
        </form>

        <aside class="resumen resumen--lateral">
            <h2>Resumen</h2>
            <ul>
                @foreach ($lineas as $linea)
                    <li>
                        <span>{{ $linea->quantity }} × {{ $linea->product->name }}</span>
                        <span>{{ number_format($linea->subtotal(), 2, ',', '.') }} €</span>
                    </li>
                @endforeach
            </ul>
            <p>Productos: <strong>{{ number_format($total, 2, ',', '.') }} €</strong></p>
            <p class="nota">El envío se suma al confirmar.</p>
        </aside>
    </div>
@endsection
