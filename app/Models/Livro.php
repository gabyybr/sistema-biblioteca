<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    protected $fillable = ['titulo', 'editora_id', 'capa', 'ano'];

    // Um livro pertence a uma editora (1:N)
    public function editora() {
        return $this->belongsTo(Editora::class);
    }
}