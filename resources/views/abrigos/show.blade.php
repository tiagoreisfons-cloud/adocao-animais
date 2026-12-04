@extends('layouts.app')

@section('titulo', $abrigo->nome)

@section('conteudo')
    <h1>{{ $abrigo->nome }}</h1>
    <p>{{ $abrigo->cidade }}
        @if ($abrigo->telefone) · Tel. {{ $abrigo->telefone }} @endif
    </p>

    <h2>Animais deste abrigo</h2>
    <div class="grelha">
        @forelse ($animais as $animal)
            <x-cartao-animal :animal="$animal->setRelation('abrigo', $abrigo)" />
        @empty
            <x-alerta>Este abrigo não tem animais registados.</x-alerta>
        @endforelse
    </div>
@endsection