<?php

namespace Database\Seeders;

use App\Models\Abrigo;
use App\Models\Animal;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $abrigos = Abrigo::pluck('id', 'slug');

        Animal::create([
            'nome' => 'Rex',
            'especie' => 'cão',
            'idade' => 4,
            'descricao' => 'Muito brincalhão e bom com crianças.',
            'abrigo_id' => $abrigos['patas-felizes'],
        ]);

        Animal::create([
            'nome' => 'Mimi',
            'especie' => 'gato',
            'idade' => 2,
            'descricao' => 'Calma e carinhosa.',
            'abrigo_id' => $abrigos['patas-felizes'],
        ]);

        Animal::create([
            'nome' => 'Bolt',
            'especie' => 'cão',
            'idade' => 1,
            'descricao' => 'Cheio de energia, precisa de espaço.',
            'abrigo_id' => $abrigos['casa-dos-bichos'],
        ]);

        Animal::create([
            'nome' => 'Luna',
            'especie' => 'gato',
            'idade' => 6,
            'descricao' => null,
            'adotado' => true,
            'abrigo_id' => $abrigos['casa-dos-bichos'],
        ]);

        Animal::create([
            'nome' => 'Tobias',
            'especie' => 'coelho',
            'idade' => 3,
            'descricao' => 'Dócil e habituado a pessoas.',
            'abrigo_id' => $abrigos['refugio-quatro-patas'],
        ]);
    }
}