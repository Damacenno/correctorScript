<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Temas do dia</title>
</head>

<body>
    @foreach ($themes as $theme)
        <a href="{{ route('write', $theme) }}" style="color: black; text-decoration: none;">
            <div style="background-color:antiquewhite; border: 1px solid black; padding: 1rem; margin: 1rem;">
                <h1>{{ $theme->theme_name }}</h1>
                <p>Foram feitas {{ $theme->theme_redactions_made }} redações para este tema hoje!</p>
            </div>
        </a>
    @endforeach
</body>

</html>
