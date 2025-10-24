<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile - Penai</title>
</head>

<body>
    <h1>Bem vindo, {{ auth()->user()->name }}</h1>

    @if (auth()->user()->corrections == 0)
        <p>Você atingiu o limite de correções para hoje.</p>
        <button onclick="window.location.href='{{ route('buy_redaction') }}'">Comprar mais</button>
    @else
        <p>Você ainda possui <a>{{ auth()->user()->corrections }}</a> correções para hoje </p>
        <button onclick="window.location.href='{{ route('write') }}'">Redigir Redação</button>
    @endif
</body>

</html>
