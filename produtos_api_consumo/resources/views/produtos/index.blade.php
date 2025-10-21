@extends('layout')

@section('conteudo')
    <h1>Lista de Produtos</h1>
    
    <div style="display: flex; justify-content: space-between;">
        <a href="{{ route('produtos.criar') }}" style="padding: 5px; border: 1px solid blue; text-decoration: none;">+ Novo Produto</a>
        <a href="{{ route('sair') }}" style="padding: 5px; border: 1px solid red; text-decoration: none;">Sair (Logout)</a>
    </div>
    
    <hr>

    @if (empty($produtos))
        <p>Nenhum produto encontrado na API.</p>
    @else
        <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produtos as $produto)
                <tr>
                    <td>{{ $produto['id'] }}</td>
                    <td>{{ $produto['nome'] }}</td>
                    <td>R$ {{ number_format($produto['preco'] ?? 0, 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('produtos.mostrar', $produto['id']) }}">Ver</a> |
                        <a href="{{ route('produtos.editar', $produto['id']) }}">Editar</a> |
                        
                        <form action="{{ route('produtos.deletar', $produto['id']) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Tem certeza que deseja remover este produto?')" style="color: red; background: none; border: none; cursor: pointer;">Remover</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection