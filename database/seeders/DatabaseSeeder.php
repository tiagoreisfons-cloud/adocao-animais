<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Primeiro o lado «um»: os animais precisam dos ids dos abrigos
        $this->call([
            AbrigoSeeder::class,
            AnimalSeeder::class,
        ]);
    }
}