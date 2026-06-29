<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function index() {
        if (!session()->has('usuario_id')) return redirect()->route('login');
        $emprestimos = Emprestimo::all();
        return view('dashboard');
    }
}