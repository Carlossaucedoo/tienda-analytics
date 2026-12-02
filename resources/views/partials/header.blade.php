<header class="cabecera">
    <div class="contenedor cabecera__contenido">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo__piedra"></span>
            Pedrusco <em>&amp; Co.</em>
        </a>

        <form action="{{ route('productos') }}" method="GET" class="buscador-rapido">
            <input type="search" name="q" placeholder="Busca una piedra..." value="{{ request('q') }}">
        </form>

        <nav class="menu">
            <a href="{{ route('productos') }}" class="menu__enlace {{ request()->routeIs('productos*') ? 'activo' : '' }}">Catálogo</a>

            @if (session('token'))
                <a href="{{ route('carrito') }}" class="menu__enlace {{ request()->routeIs('carrito') ? 'activo' : '' }}">
                    Carrito
                    @php($enCarrito = auth()->user()->cart()->sum('quantity'))
                    @if ($enCarrito > 0)
                        <span class="contador">{{ $enCarrito }}</span>
                    @endif
                </a>
                <a href="{{ route('pedidos') }}" class="menu__enlace {{ request()->routeIs('pedidos*') ? 'activo' : '' }}">Pedidos</a>
                <a href="{{ route('cuenta') }}" class="menu__enlace {{ request()->routeIs('cuenta') ? 'activo' : '' }}">{{ session('name') }}</a>

                @if (auth()->user()->is_admin)
                    <a href="{{ url('/admin') }}" class="menu__enlace menu__enlace--admin">Panel</a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="menu__boton">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="menu__enlace">Entrar</a>
                <a href="{{ route('register') }}" class="boton boton--pequeno">Crear cuenta</a>
            @endif
        </nav>
    </div>
</header>
