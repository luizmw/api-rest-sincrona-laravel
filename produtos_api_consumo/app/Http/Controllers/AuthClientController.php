<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthClientController extends Controller
{
private $urlApiLogin = 'http://127.0.0.1:8000/api/login';

    public function exibirFormularioLogin()
    {
        return view('autenticacao.login'); // view de login
    }

    
    /**
     * Tenta fazer o login na API e obter o token.
     */
    public function logar(Request $request)
    {
        // validação básica (client-Side)
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // Tenta fazer login na API usando o Cliente HTTP do Laravel
        $resposta = Http::post($this->urlApiLogin, $request->only('email', 'password'));

        // Verifica se a API retornou Status 200 OK
        if ($resposta->successful()) {
            // Guarda a 'chave' (token) na sessão local do cliente:
            Session::put('api_token', $resposta->json('token')); 
            return redirect()->route('produtos.index')->with('sucesso', 'Login efetuado');
        }
        // Se falhar mantem a view de login mostrando mensagem de erro:
        return back()->with('erro', 'Usuário ou senha inválidos')->withInput();
    }
}