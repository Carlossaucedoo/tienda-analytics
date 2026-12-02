@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('contenido')
    <h1>Catálogo</h1>

    <div class="catalogo">
        <form action="{{ route('productos') }}" method="GET" class="filtros">
            <label>
                Buscar
                <input type="search" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="nombre, origen...">
            </label>

            <label>
                Familia
                <select name="categoria">
                    <option value="">Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->slug }}" @selected(($filtros['categoria'] ?? '') === $categoria->slug)>{{ $categoria->name }}</option>
                    @endforeach
                </select>
            </label>

            <label>
                Temperamento
                <select name="temperamento">
                    <option value="">Cualquiera</option>
                    @foreach ($temperamentos as $clave => $nombre)
                        <option value="{{ $clave }}" @selected(($filtros['temperamento'] ?? '') === $clave)>{{ $nombre }}</option>
                    @endforeach
                </select>
            </label>

            <fieldset class="filtros__precio">
                <legend>Precio (€)</legend>
                <input type="number" name="min" min="0" step="1" placeholder="mín" value="{{ $filtros['min'] ?? '' }}">
                <input type="number" name="max" min="0" step="1" placeholder="máx" value="{{ $filtros['max'] ?? '' }}">
            </fieldset>

            <label>
                Tamaño
                <select name="peso">
                    <option value="">Da igual</option>
                    <option value="bolsillo" @selected(($filtros['peso'] ?? '') === 'bolsillo')>De bolsillo (&lt; 200 g)</option>
                    <option value="mano" @selected(($filtros['peso'] ?? '') === 'mano')>Cabe en la mano</option>
                    <option value="brazos" @selected(($filtros['peso'] ?? '') === 'brazos')>Hay que cogerla con los dos brazos</option>
                </select>
            </label>

            <label>
                Ordenar
                <select name="orden">
                    <option value="nuevas">Recién llegadas</option>
                    <option value="barato" @selected(($filtros['orden'] ?? '') === 'barato')>Más baratas</option>
                    <option value="caro" @selected(($filtros['orden'] ?? '') === 'caro')>Más caras</option>
                    <option value="ligera" @selected(($filtros['orden'] ?? '') === 'ligera')>Más ligeras</option>
                    <option value="pesada" @selected(($filtros['orden'] ?? '') === 'pesada')>Más pesadas</option>
                </select>
            </label>

            <label class="filtros__check">
                <input type="checkbox" name="stock" value="1" @checked(! empty($filtros['stock']))>
                Solo las que siguen disponibles
            </label>

            <button type="submit" class="boton">Filtrar</button>
            <a href="{{ route('productos') }}" class="filtros__limpiar">Quitar filtros</a>
        </form>

        <div>
            <p class="resultados">{{ $productos->total() }} {{ $productos->total() === 1 ? 'piedra' : 'piedras' }}</p>

            @if ($productos->isEmpty())
                <div class="vacio">
                    <p>Ninguna piedra cumple eso. Prueba a ser menos exigente.</p>
                </div>
            @else
                <div class="rejilla rejilla--tres">
                    @foreach ($productos as $producto)
                        @include('partials.producto', ['producto' => $producto])
                    @endforeach
                </div>

                {{ $productos->links('partials.paginacion') }}
            @endif
        </div>
    </div>
@endsection
