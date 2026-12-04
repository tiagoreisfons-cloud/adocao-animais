<?php

namespace App\Http\Controllers;

use App\Models\Abrigo;
use Illuminate\View\View;

class AbrigoController extends Controller
{
    public function show(Abrigo $abrigo): View
    {
        return view('abrigos.show', [
            'abrigo' => $abrigo,
            'animais' => $abrigo->animais()->orderBy('nome')->get(),
        ]);
    }
}