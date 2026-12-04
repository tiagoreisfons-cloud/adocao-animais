<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug', 'cidade', 'telefone'])]
class Abrigo extends Model
{
    public function animais(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}