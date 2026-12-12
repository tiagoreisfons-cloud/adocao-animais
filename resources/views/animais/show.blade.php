@extends('layouts.app')

@section('titulo', $animal->nome)

@section('conteudo')
    <h1>{{ $animal->nome }}</h1>

    @if ($animal->adotado)
        <x-alerta tipo="aviso">Este animal já foi adotado.</x-alerta>
    @endif

    <p>Espécie: {{ ucfirst($animal->especie) }}</p>
    <p>Idade: {{ $animal->idade }} {{ $animal->idade == 1 ? 'ano' : 'anos' }}</p>
    @if ($animal->data_entrada)
        <p>No abrigo desde: {{ $animal->data_entrada->format('d/m/Y') }}</p>
    @endif
    @if ($animal->descricao)
        <p>{{ $animal->descricao }}</p>
    @endif

    @if ($animal->abrigo)
        <p>Abrigo:
            <a href="{{ route('abrigos.show', $animal->abrigo) }}">{{ $animal->abrigo->nome }}</a>
            ({{ $animal->abrigo->cidade }})
        </p>
    @endif

    <p><a href="{{ route('animais.index') }}">Voltar aos animais</a></p>
@endsection