<?php

namespace Database\Seeders;

use App\Models\Abrigo;
use Illuminate\Database\Seeder;

class AbrigoSeeder extends Seeder
{
    public function run(): void
    {
        Abrigo::create([
            'nome' => 'Abrigo Patas Felizes',
            'slug' => 'patas-felizes',
            'cidade' => 'Vila Nova de Gaia',
            'telefone' => '220000001',
        ]);

        Abrigo::create([
            'nome' => 'Casa dos Bichos',
            'slug' => 'casa-dos-bichos',
            'cidade' => 'Porto',
            'telefone' => '220000002',
        ]);

        Abrigo::create([
            'nome' => 'Refúgio Quatro Patas',
            'slug' => 'refugio-quatro-patas',
            'cidade' => 'Santa Maria da Feira',
            'telefone' => null,
        ]);
    }
}