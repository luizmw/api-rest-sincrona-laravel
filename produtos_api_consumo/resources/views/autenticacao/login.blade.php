@extends('layout')
@section('conteudo')
    <h1>Login do Cliente</h1>
    <p>Use as credenciais de teste da API (ex: fulano@example.com / fulano)</p>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('login.cliente') }}">
        @csrf 
        
        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required><br><br>
        
        <label for="password">Senha:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        
        <button type="submit">Entrar</button>
    </form>
@endsection


