<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Início') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topo">
        <strong>{{ config('app.name') }}</strong>
        <nav>
            <a href="{{ route('inicio') }}"
               @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a>
            <a href="{{ route('animais.index') }}"
               @if (request()->routeIs('animais.*')) aria-current="page" @endif>Animais</a>
        </nav>
    </header>

    <main class="contentor">
        @yield('conteudo')
    </main>

    <footer class="rodape">
        {{ config('app.name') }} · ISLA Gaia · {{ date('Y') }}
    </footer>
</body>
</html>