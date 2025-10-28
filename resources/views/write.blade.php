<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamada à OpenAI</title>
</head>

<body>
    <h1>Enviar Dados para OpenAI</h1>
    <p>Tema: <b>{{ $theme->theme_name}}</b></p>
    <button onclick="window.location.href='{{ route('profile') }}'">Voltar ao perfil</button>

    @if (session('error'))
        <div style="color:red;">{{ session('error') }}</div>
    @endif

    <form action="{{ route('write.send') }}" method="POST">
        @csrf
        <label>Campo 1:</label>
        <input type="text" name="campo1" value="{{ $inputs['campo1'] ?? '' }}" required><br>

        <label>Campo 2:</label>
        <input type="text" name="campo2" value="{{ $inputs['campo2'] ?? '' }}" required><br>

        <label>Campo 3:</label>
        <input type="text" name="campo3" value="{{ $inputs['campo3'] ?? '' }}" required><br>

        <button type="submit">Enviar</button>
    </form>

    @isset($response)
        <h2>Resultado da Avaliação</h2>
        <p>Tempo de processamento: {{ $tempo }}</p>
        <pre>{{ $response }}</pre> <!-- exibe a string bruta -->
    @endisset


</body>

</html>
