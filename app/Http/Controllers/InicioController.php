<?php

namespace App\Http\Controllers;

use App\Models\Abrigo;
use App\Models\Animal;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        return view('inicio', [
            'abrigos' => Abrigo::withCount('animais')->orderBy('nome')->get(),
            'recentes' => Animal::with('abrigo')
                ->where('adotado', false)
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}