<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Pedrusco & Co.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('partials.header')

    <main class="contenedor">
        @if (session('status'))
            <p class="aviso aviso--ok">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="aviso aviso--error">{{ session('error') }}</p>
        @endif

        @yield('contenido')
    </main>

    @include('partials.footer')
</body>
</html>
