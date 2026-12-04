@props(['animal'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <span class="etiqueta">{{ ucfirst($animal->especie) }}</span>
    @if ($animal->adotado)
        <span class="etiqueta etiqueta-adotado">Adotado</span>
    @endif
    <h3><a href="{{ route('animais.show', $animal) }}">{{ $animal->nome }}</a></h3>
    <p>
        {{ $animal->idade }} {{ $animal->idade == 1 ? 'ano' : 'anos' }}
        @if ($animal->abrigo)
            · <a href="{{ route('abrigos.show', $animal->abrigo) }}">{{ $animal->abrigo->nome }}</a>
        @endif
    </p>
</article>