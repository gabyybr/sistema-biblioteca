<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Permite que estes campos sejam salvos diretamente no banco [cite: 10]
    protected $fillable = ['nome', 'descricao'];
}