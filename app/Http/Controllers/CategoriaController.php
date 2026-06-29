<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index() {
        if (!session()->has('usuario_id')) return redirect()->route('login');
        $categorias = Categoria::all();
        return view('dashboard');
    }
}