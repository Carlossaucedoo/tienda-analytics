<article class="tarjeta">
    <a href="{{ route('productos.show', [$producto, 'desde' => $origen ?? 'catalogo']) }}" class="tarjeta__foto">
        @include('partials.piedra', ['producto' => $producto])
    </a>

    <div class="tarjeta__cuerpo">
        <p class="etiqueta">{{ $producto->category->name }}</p>
        <h3 class="tarjeta__titulo">
            <a href="{{ route('productos.show', [$producto, 'desde' => $origen ?? 'catalogo']) }}">{{ $producto->name }}</a>
        </h3>
        <p class="tarjeta__datos">{{ $producto->temperamento() }} · {{ number_format($producto->weight, 0, ',', '.') }} g</p>

        <div class="tarjeta__pie">
            <span class="precio">{{ number_format($producto->price, 2, ',', '.') }} €</span>
            @if ($producto->stock === 0)
                <span class="agotada">Adoptada</span>
            @endif
        </div>
    </div>
</article>
