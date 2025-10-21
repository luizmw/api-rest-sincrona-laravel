<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cliente API Produtos</title>
</head>
<body>
    <div style="padding: 20px;">
        
        @if (session('sucesso'))
            <p style="color: green; border: 1px solid green; padding: 10px;">{{ session('sucesso') }}</p>
        @endif
        @if (session('erro'))
            <p style="color: red; border: 1px solid red; padding: 10px;">{{ session('erro') }}</p>
        @endif
        @if (session('aviso'))
            <p style="color: orange; border: 1px solid orange; padding: 10px;">{{ session('aviso') }}</p>
        @endif
        
        @yield('conteudo')
        
    </div>
</body>
</html>