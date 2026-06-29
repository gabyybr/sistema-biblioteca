<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editora extends Model
{
    protected $fillable = ['nome', 'cidade'];

    // Uma editora tem muitos livros (1:N)
    public function livros() {
        return $this->hasMany(Livro::class);
    }
}