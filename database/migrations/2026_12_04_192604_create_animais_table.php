<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animais', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 60);
            $table->string('especie', 20);
            $table->unsignedTinyInteger('idade');
            $table->text('descricao')->nullable();
            $table->boolean('adotado')->default(false);
            $table->foreignId('abrigo_id')->nullable()
                  ->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animais');
    }
};