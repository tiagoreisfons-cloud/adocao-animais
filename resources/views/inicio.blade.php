@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>Adoção de animais</h1>
    <p>Encontra o teu novo companheiro nos abrigos da região.</p>

    <h2>Animais à espera de casa</h2>
    <div class="grelha">
        @forelse ($recentes as $animal)
            <x-cartao-animal :animal="$animal" />
        @empty
            <x-alerta>Não há animais disponíveis neste momento.</x-alerta>
        @endforelse
    </div>
    <p><a href="{{ route('animais.index') }}" class="botao">Ver todos os animais</a></p>

    <h2>Abrigos</h2>
    <ul>
        @foreach ($abrigos as $abrigo)
            <li>
                <a href="{{ route('abrigos.show', $abrigo) }}">{{ $abrigo->nome }}</a>
                ({{ $abrigo->animais_count }}
                {{ $abrigo->animais_count == 1 ? 'animal' : 'animais' }})
            </li>
        @endforeach
    </ul>
@endsection