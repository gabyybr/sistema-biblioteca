<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
    public function gerarPdf()
    {
        // Puxa os dados do banco
        $livros = Livro::with('editora')->get();

        // Usa a função app() global para renderizar o PDF (Adeus aviso do VSCode!)
        $pdf = app('dompdf.wrapper')->loadView('relatorios.livros', compact('livros'));

        return $pdf->download('relatorio_de_livros.pdf');
    }
}