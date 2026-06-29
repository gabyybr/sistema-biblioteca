<?php

use App\Http\Controllers\EditoraController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EmprestimoController;
use Illuminate\Support\Facades\Route;

// Rotas de Autenticação
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.enviar');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grupo de Rotas Protegidas direto por Validação de Sessão
Route::middleware([\Illuminate\Session\Middleware\StartSession::class])->group(function () {
    
    Route::get('/', function () {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login');
        }
        $editoras = \App\Models\Editora::withCount('livros')->get();
        return view('dashboard', compact('editoras'));
    })->name('dashboard');

    // OS 5 CRUDs EXIGIDOS COMPLETOS E GERENCIADOS AQUI:
    Route::resource('editoras', EditoraController::class);
    Route::resource('livros', LivroController::class);
    Route::resource('autores', AutorController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('emprestimos', EmprestimoController::class);
    
});