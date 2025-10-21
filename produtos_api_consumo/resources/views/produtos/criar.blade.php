@extends('layout')

@section('conteudo')
    <h1>Criar Novo Produto</h1>
    
    <a href="{{ route('produtos.index') }}">Voltar para a Lista</a>
    <hr>

    <form method="POST" action="{{ route('produtos.salvar') }}">
        @csrf 
        
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required><br><br>
        
        <label for="preco">Preço:</label><br>
        <input type="number" id="preco" name="preco" step="0.01" value="{{ old('preco') }}" required><br><br>
        
        <label for="descricao">Descrição:</label><br>
        <textarea id="descricao" name="descricao">{{ old('descricao') }}</textarea><br><br>
        
        <button type="submit">Salvar Produto</button>
    </form>
@endsection