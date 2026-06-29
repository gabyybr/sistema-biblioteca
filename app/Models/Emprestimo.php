<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    // Permite que estes campos sejam salvos diretamente no banco [cite: 10]
    protected $fillable = ['user_id', 'livro_id', 'data_retirada'];

    // Relacionamento: Um empréstimo pertence a um Usuário (Exibir nome em vez de ID) [cite: 10]
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relacionamento: Um empréstimo pertence a um Livro (Exibir título em vez de ID) [cite: 10]
    public function livro() {
        return $this->belongsTo(Livro::class);
    }
}