@extends('layout')

@section('conteudo')
    <h1>Editar Produto: {{ $produto['nome'] ?? 'N/A' }}</h1>
    
    <a href="{{ route('produtos.index') }}">Voltar para a Lista</a>
    <hr>

    <form method="POST" action="{{ route('produtos.atualizar', $produto['id']) }}">
        @csrf
        @method('PUT') 
        
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" value="{{ $produto['nome'] ?? '' }}" required><br><br>
        
        <label for="preco">Preço:</label><br>
        <input type="number" id="preco" name="preco" step="0.01" value="{{ $produto['preco'] ?? '' }}" required><br><br>
        
        <label for="descricao">Descrição:</label><br>
        <textarea id="descricao" name="descricao">{{ $produto['descricao'] ?? '' }}</textarea><br><br>
        
        <button type="submit">Atualizar Produto</button>
    </form>
@endsection