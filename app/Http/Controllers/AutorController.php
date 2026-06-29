<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index() {
        if (!session()->has('usuario_id')) return redirect()->route('login');
        $autores = Autor::all();
        return view('dashboard'); // Redireciona pro painel principal para simplificar o fluxo visual
    }
}