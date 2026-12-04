<?php

use App\Http\Controllers\AbrigoController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/animais', [AnimalController::class, 'index'])
    ->name('animais.index');
Route::get('/animais/{animal}', [AnimalController::class, 'show'])
    ->whereNumber('animal')
    ->name('animais.show');

Route::get('/abrigos/{abrigo:slug}', [AbrigoController::class, 'show'])
    ->name('abrigos.show');

Route::fallback(fn () => response()->view('errors.404', [], 404));