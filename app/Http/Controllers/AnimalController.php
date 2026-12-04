<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function index(Request $request): View
    {
        $especie = $request->query('especie');

        $animais = Animal::with('abrigo')
            ->when($especie, fn ($q) => $q->where('especie', $especie))
            ->orderBy('nome')
            ->get();

        return view('animais.index', [
            'animais' => $animais,
            'especie' => $especie,
            'especies' => Animal::distinct()->orderBy('especie')->pluck('especie'),
        ]);
    }

    public function show(Animal $animal): View
    {
        return view('animais.show', ['animal' => $animal->load('abrigo')]);
    }
}