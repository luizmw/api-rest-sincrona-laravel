@extends('layout')

@section('conteudo')
    <h1>Detalhes do Produto: {{ $produto['nome'] ?? 'N/A' }}</h1>
    
    <a href="{{ route('produtos.index') }}">Voltar para a Lista</a>
    <hr>

    <p><strong>ID:</strong> {{ $produto['id'] ?? 'N/A' }}</p>
    <p><strong>Nome:</strong> {{ $produto['nome'] ?? 'N/A' }}</p>
    <p><strong>Preço:</strong> R$ {{ number_format($produto['preco'] ?? 0, 2, ',', '.') }}</p>
    <p><strong>Descrição:</strong> {{ $produto['descricao'] ?? 'Sem descrição' }}</p>
    <p><strong>Criado em:</strong> {{ $produto['created_at'] ?? 'N/A' }}</p>

    <br>
    <a href="{{ route('produtos.editar', $produto['id']) }}">Editar Produto</a>
@endsection