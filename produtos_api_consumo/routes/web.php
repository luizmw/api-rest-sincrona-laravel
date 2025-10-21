<?php
use App\Http\Controllers\AuthClientController;
use App\Http\Controllers\ProdutoClienteController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route; 

Route::get('/', function () {});


// Rota livre para o login na API:
Route::get('/login', [AuthClientController::class, 'exibirFormularioLogin'])->name('login.cliente');
Route::post('/login', [AuthClientController::class, 'logar']);

//Middleware para proteção de acesso:
Route::middleware('auth.api.cliente')->group(function(){
    //Rotas para o CRUD da API:
    Route::resource('produtos', ProdutoClienteController::class)->names([
        'index' => 'produtos.index',
        'create' => 'produtos.criar',
        'store' => 'produtos.salvar',
        'show' => 'produtos.mostrar',
        'edit' => 'produtos.editar',
        'update' => 'produtos.atualizar',
        'destroy' => 'produtos.deletar',
    ]);
    
    // encerra a sessão do usuário, removendo o token armazenado na sessão do usuario:
    Route::get('/sair', function () {
        Session::forget('api_token');
        return redirect()->route('login.cliente')->with('sucesso', 'Sessão encerrada.');
    })->name('sair');

    // Rota inicial do site
    Route::get('/', function () {
        return redirect()->route('produtos.index');
    });
});