<header class="topo">
    <strong>{{ config('app.name') }}</strong>
    <nav>
        <a href="{{ route('inicio') }}"
           @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a>
        <a href="{{ route('animais.index') }}"
           @if (request()->routeIs('animais.*')) aria-current="page" @endif>Animais</a>
    </nav>
</header>