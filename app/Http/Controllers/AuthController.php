<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function mostrarLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // Validação obrigatória dos campos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Busca o usuário pelo e-mail
        $usuario = User::where('email', $request->email)->first();

        // Verifica a senha de forma segura
        if ($usuario && Hash::check($request->password, $usuario->password)) {
            // Salva o ID do usuário na Sessão (Exigência do Checklist)
            session(['usuario_id' => $usuario->id, 'usuario_nome' => $usuario->nome]);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['erro' => 'E-mail ou senha inválidos.']);
    }

    public function logout() {
        // Limpa a sessão ao sair
        session()->forget(['usuario_id', 'usuario_nome']);
        return redirect()->route('login');
    }
}