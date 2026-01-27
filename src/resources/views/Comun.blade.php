@extends('plantilla')

@section('content')
<h1>Lista de Nombres Comunes</h1>
<ul>
    @foreach ($nombres1 as $nombre)
        @if (in_array($nombre, $nombres2))
            <li>{{ $nombre }}</li>
        @endif
    @endforeach
</ul>
@endsection
