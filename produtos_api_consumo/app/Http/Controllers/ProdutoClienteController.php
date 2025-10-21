<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ProdutoClienteController extends Controller
{
    // obtem a URL base da API:
    private $apiBaseUrl = 'http://127.0.0.1:8000/api/produtos';

    // Configura o cliente HTTP com a chave (token) de sessão:
    private function clienteHttp()
    {
        $token = Session::get('api_token');
        // retorna o cabeçalho Authorization: Bearer <token>
        return Http::withToken($token);
    }

    /**
     * função para listar todos os produtos cadastrados: 
     */
    public function index()
    {
        $resposta = $this->clienteHttp()->get($this->apiBaseUrl);
        
        if ($resposta->successful()) {
            $produtos = $resposta->json(); // Transforma o JSON da API em um array PHP
            return view('produtos.index', compact('produtos')); 
        }
        
        // Se falhou (token inválido, etc.), força o logout
        return redirect()->route('sair')->with('erro', 'Erro API. Faça login novamente.');
    }

    /**
     * mostra detalhes de um produto especificado pelo ID:
     */
    public function show(string $id)
    {
        $resposta = $this->clienteHttp()->get("{$this->apiBaseUrl}/{$id}");

        if ($resposta->successful()) {
            $produto = $resposta->json();
            return view('produtos.mostrar', compact('produto'));
        }

        return redirect()->route('produtos.index')->with('erro', 'Produto não encontrado.');
    }

    /**
     * salva um novo produto na API 
     */
    // primeiro chama a view de cadastro (que contem o formulário):
    public function create()
    {
        return view('produtos.criar');
    }
    //Insere o novo registro na API:
    public function store(Request $request)
    {
        // Envia os dados para a API (a API fará uma segunda validação)
        $resposta = $this->clienteHttp()->post($this->apiBaseUrl, $request->all());

        if ($resposta->successful() || $resposta->status() === 201) {
            return redirect()->route('produtos.index')->with('sucesso', 'Produto cadastrado!');
        }
        // Em caso de erro (422 ou outro), retorna com msg simples.
        return back()->with('erro', 'Não foi possível efetuar o cadastro.salvar.')->withInput();
    }

    /**
     * Update / edita um registro da API:
     * 1. busca o registro na API
     * 2. permite atualização
     */

    //1.
    public function edit(string $id)
    {
        $resposta = $this->clienteHttp()->get("{$this->apiBaseUrl}/{$id}");
        
        if ($resposta->successful()) {
            $produto = $resposta->json();
            // passa o array do registro para a view mostrar:
            return view('produtos.editar', compact('produto'));
        }
        return redirect()->route('produtos.index')->with('erro', 'Produto não encontrado');
    }

    //2. 
    public function update(Request $request, string $id)
    {
        $resposta = $this->clienteHttp()->put("{$this->apiBaseUrl}/{$id}", $request->all());

        if ($resposta->successful()) {
            return redirect()->route('produtos.index')->with('sucesso', 'Produto atualizado com sucesso na API!');
        }
        
        return back()->with('erro', 'Não foi possível atualizar. Verifique os dados.')->withInput();
    }
    
    /**
     * Remove o produto da API, conforme ID passado por parâmetro
     */
    public function destroy(string $id)
    {
        $resposta = $this->clienteHttp()->delete("{$this->apiBaseUrl}/{$id}");

        // Sucesso na exclusão é geralmente 200 OK ou 204 No Content
        if ($resposta->successful() || $resposta->status() === 204) {
            return redirect()->route('produtos.index')->with('sucesso', 'Produto removido com sucesso!');
        }
        
        return back()->with('erro', 'Erro ao remover produto.');
    }
}