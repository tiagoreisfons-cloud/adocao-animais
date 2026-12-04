@extends('layouts.app')

@section('titulo', 'Animais')

@section('conteudo')
    <h1>Animais @if ($especie) ({{ $especie }}) @endif</h1>

    <p class="filtros">
        <a href="{{ route('animais.index') }}">todos</a>
        @foreach ($especies as $e)
            · <a href="{{ route('animais.index', ['especie' => $e]) }}">{{ $e }}</a>
        @endforeach
    </p>

    <div class="grelha">
        @forelse ($animais as $animal)
            <x-cartao-animal :animal="$animal" />
        @empty
            <x-alerta tipo="aviso">Não há animais para mostrar.</x-alerta>
        @endforelse
    </div>
@endsection