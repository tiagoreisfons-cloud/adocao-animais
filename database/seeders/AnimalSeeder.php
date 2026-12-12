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

        $animais = [
            ['Rex', 'cão', 4, '2026-03-10', 'Muito brincalhão e bom com crianças.', false, 'patas-felizes'],
            ['Mimi', 'gato', 2, '2026-05-22', 'Calma e carinhosa.', false, 'patas-felizes'],
            ['Thor', 'cão', 7, '2025-11-03', 'Tranquilo, ideal para quem prefere passeios curtos.', false, 'patas-felizes'],
            ['Nala', 'gato', 1, '2026-09-15', 'Curiosa e muito ativa.', false, 'patas-felizes'],
            ['Bolt', 'cão', 1, '2026-08-01', 'Cheio de energia, precisa de espaço.', false, 'casa-dos-bichos'],
            ['Luna', 'gato', 6, '2026-01-18', null, true, 'casa-dos-bichos'],
            ['Max', 'cão', 3, '2026-04-27', 'Obediente e sociável com outros cães.', false, 'casa-dos-bichos'],
            ['Tigre', 'gato', 5, '2026-06-09', 'Independente, gosta de janelas ao sol.', false, 'casa-dos-bichos'],
            ['Tobias', 'coelho', 3, '2026-07-12', 'Dócil e habituado a pessoas.', false, 'refugio-quatro-patas'],
            ['Estrela', 'coelho', 2, '2026-10-05', 'Muito tímida no início, depois afetuosa.', false, 'refugio-quatro-patas'],
            ['Bella', 'cão', 9, '2025-12-20', 'Idosa, precisa de uma casa calma.', true, 'refugio-quatro-patas'],
            ['Simba', 'gato', 4, '2026-11-02', 'Brincalhão e gosta de colo.', false, 'refugio-quatro-patas'],
        ];

        foreach ($animais as [$nome, $especie, $idade, $entrada, $descricao, $adotado, $abrigo]) {
            Animal::create([
                'nome' => $nome,
                'especie' => $especie,
                'idade' => $idade,
                'data_entrada' => $entrada,
                'descricao' => $descricao,
                'adotado' => $adotado,
                'abrigo_id' => $abrigos[$abrigo],
            ]);
        }
    }
}