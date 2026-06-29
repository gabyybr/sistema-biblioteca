<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    // Define o nome correto da tabela no plural adotado na migration
    protected $table = 'perfils';

    // Permite que estes campos sejam salvos diretamente no banco [cite: 10]
    protected $fillable = ['user_id', 'telefone', 'biografia'];

    // Relacionamento 1:1 (Um perfil pertence a um único Usuário) [cite: 10]
    public function user() {
        return $this->belongsTo(User::class);
    }
}