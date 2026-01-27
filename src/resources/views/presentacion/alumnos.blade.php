<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Alumnos</title>
</head>
<body>
    <h1>Lista de Alumnos</h1>
    <ul>
        @foreach ($listaAlumnos as $alumno)
            <li>{{ $alumno }}</li>
        @endforeach
        <a href="{{ route('ruta.alumnos') }}">Ir a alumnos</a>
    </ul>
</body>
</html>