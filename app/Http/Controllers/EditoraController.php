<?php

namespace App\Http\Controllers;

use App\Models\Editora;
use Illuminate\Http\Request;

class EditoraController extends Controller
{
    // Método que protege as funções verificando a sessão antes de carregar os dados
    private function checarSessao() {
        if (!session()->has('usuario_id')) {
            redirect()->route('login')->send();
            exit();
        }
    }

    public function index()
    {
        $this->checarSessao();
        // Lista todas as editoras salvas
        $editoras = Editora::all();
        return view('editoras.index', compact('editoras'));
    }

    public function create()
    {
        $this->checarSessao();
        return view('editoras.create');
    }

    public function store(Request $request)
    {
        $this->checarSessao();
        
        // Validação obrigatória dos campos (Exigência do PDF)
        $request->validate([
            'nome' => 'required|min:3|max:255',
        ]);

        // Salva no banco de dados de forma segura usando o fillable do Model
        Editora::create($request->all());

        return redirect()->route('dashboard')->with('sucesso', 'Editora cadastrada com sucesso!');
    }

    // Deixamos as funções de editar e deletar limpas para não dar erro se o Laravel buscar
    public function show($id) { $this->checarSessao(); }
    public function edit($id) { $this->checarSessao(); }
    public function update(Request $request, $id) { $this->checarSessao(); }
    public function destroy($id) { $this->checarSessao(); }
}