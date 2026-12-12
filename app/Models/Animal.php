<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('animais')]
#[Fillable(['nome', 'especie', 'idade', 'data_entrada', 'descricao', 'adotado', 'abrigo_id'])]
class Animal extends Model
{
    protected function casts(): array
    {
        return [
            'adotado' => 'boolean',
            'data_entrada' => 'date',
        ];
    }

    public function abrigo(): BelongsTo
    {
        return $this->belongsTo(Abrigo::class);
    }
}