@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="portada">
        <div>
            <p class="portada__antetitulo">Tienda de adopción de piedras</p>
            <h1>Cada piedra tiene un carácter. Encuentra la tuya.</h1>
            <p class="portada__texto">
                Guijarros tímidos, rocas volcánicas con mal despertar y meteoritos que juran venir de muy lejos.
                Todas vienen con su ficha de personalidad y un certificado de que nunca han mordido a nadie.
            </p>
            <a href="{{ route('productos') }}" class="boton">Ver el catálogo</a>
        </div>
        <div class="portada__montaña">
            @foreach ($destacados->take(3) as $producto)
                @include('partials.piedra', ['producto' => $producto, 'tamano' => 'piedra--grande'])
            @endforeach
        </div>
    </section>

    <section class="bloque">
        <h2>Busca por familia</h2>
        <div class="categorias">
            @foreach ($categorias as $categoria)
                <a href="{{ route('productos', ['categoria' => $categoria->slug]) }}" class="categoria">
                    <strong>{{ $categoria->name }}</strong>
                    <span>{{ $categoria->description }}</span>
                    <small>{{ $categoria->products_count }} piedras</small>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bloque">
        <h2>Esperando familia</h2>
        <div class="rejilla">
            @foreach ($destacados as $producto)
                @include('partials.producto', ['producto' => $producto, 'origen' => 'home'])
            @endforeach
        </div>
    </section>
@endsection
