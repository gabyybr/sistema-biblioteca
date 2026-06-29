<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    // Define a tabela correta do banco de dados (já que o Laravel por padrão busca "autors")
    protected $table = 'autores';

    // Permite que estes campos sejam salvos diretamente no banco [cite: 10]
    protected $fillable = ['nome', 'foto', 'nacionalidade'];
}