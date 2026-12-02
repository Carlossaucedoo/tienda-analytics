@extends('layouts.app')

@section('titulo', $product->name)

@section('contenido')
    <p class="migas">
        <a href="{{ route('productos') }}">Catálogo</a> /
        <a href="{{ route('productos', ['categoria' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    </p>

    <div class="ficha">
        <div class="ficha__foto">
            @include('partials.piedra', ['producto' => $product, 'tamano' => 'piedra--enorme'])
        </div>

        <div class="ficha__info">
            <p class="etiqueta">{{ $product->category->name }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="precio precio--grande">{{ number_format($product->price, 2, ',', '.') }} €</p>

            <p class="ficha__descripcion">{{ $product->description }}</p>

            <dl class="ficha__datos">
                <dt>Temperamento</dt>
                <dd>{{ $product->temperamento() }}</dd>
                <dt>Peso</dt>
                <dd>{{ number_format($product->weight, 0, ',', '.') }} g</dd>
                <dt>Procedencia</dt>
                <dd>{{ $product->origin }}</dd>
                <dt>Disponibles</dt>
                <dd>{{ $product->stock > 0 ? $product->stock : 'Ninguna, ya tienen casa' }}</dd>
            </dl>

            @if ($product->stock > 0)
                <form action="{{ route('carrito.store', $product) }}" method="POST" class="ficha__comprar">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ min($product->stock, 20) }}" aria-label="Cantidad">
                    <button type="submit" class="boton">Añadir al carrito</button>
                </form>
                @unless (session('token'))
                    <p class="nota">Necesitas una cuenta para adoptar.</p>
                @endunless
            @endif
        </div>
    </div>

    @if ($parecidas->isNotEmpty())
        <section class="bloque">
            <h2>De la misma familia</h2>
            <div class="rejilla rejilla--tres">
                @foreach ($parecidas as $producto)
                    @include('partials.producto', ['producto' => $producto, 'origen' => 'relacionadas'])
                @endforeach
            </div>
        </section>
    @endif
@endsection
