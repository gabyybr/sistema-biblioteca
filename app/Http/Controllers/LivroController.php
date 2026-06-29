<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Editora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LivroController extends Controller
{
    public function index(Request $request) {
        $busca = $request->input('busca');
        // Busca funcional + Relacionamento trazendo o nome da Editora em vez do ID
        $livros = Livro::when($busca, function ($query, $busca) {
            return $query->where('titulo', 'like', "%{$busca}%");
        })->with('editora')->get();

        return view('livros.index', compact('livros'));
    }

    public function create() {
        $editoras = Editora::all(); // Para preencher o <select> no formulário
        return view('livros.create', compact('editoras'));
    }

    public function edit($id)
    {
        if (!session()->has('usuario_id')) return redirect()->route('login');

        // Busca o livro que vai ser editado
        $livro = \App\Models\Livro::findOrFail($id);
        
        // Busca todas as editoras para aparecerem no <select> da edição
        $editoras = \App\Models\Editora::all();

        return view('livros.edit', compact('livro', 'editoras'));
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('usuario_id')) return redirect()->route('login');

        $livro = \App\Models\Livro::findOrFail($id);

        // Validação básica dos campos obrigatórios
        $request->validate([
            'titulo' => 'required|min:3|max:255',
            'ano' => 'required|numeric',
            'editora_id' => 'required',
        ]);

        // Se foi enviada uma nova capa, guarda o arquivo
        $dados = $request->all();
        if ($request->hasFile('capa')) {
            $dados['capa'] = $request->file('capa')->store('capas', 'public');
        }

        // Atualiza os dados no banco de dados
        $livro->update($dados);

        return redirect()->route('livros.index')->with('sucesso', 'Livro atualizado com sucesso!');
    }

    public function store(Request $request) {
        // Validação de Dados exigida no PDF
        $request->validate([
            'titulo' => 'required',
            'editora_id' => 'required',
            'capa' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'ano' => 'required|numeric'
        ]);

        $dados = $request->all();

        // Upload de Imagem
        if ($request->hasFile('capa')) {
            $dados['capa'] = $request->file('capa')->store('capas', 'public');
        }

        Livro::create($dados);
        return redirect()->route('livros.index');
    }

    public function destroy($id) {
        $livro = Livro::findOrFail($id);
        
        // Exclusão física do arquivo de imagem ao deletar
        if ($livro->capa && Storage::disk('public')->exists($livro->capa)) {
            Storage::disk('public')->delete($livro->capa);
        }

        $livro->delete();
        return redirect()->route('livros.index');
    }
}