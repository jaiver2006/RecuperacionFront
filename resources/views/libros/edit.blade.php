@extends('layouts.app')

@section('content')

<h1>Editar libro</h1>

<form action="{{ route('libros.update', $libro['id']) }}" method="POST">

@csrf
@method('PUT')

<label>
    Editorial:
    <br>
    <input type="text" name="editorial" value="{{ old('editorial', $libro['editorial'] ?? '') }}">
</label>
<br><br>

<label>
    Autor:
    <br>
    <input type="text" name="autor" value="{{ old('autor', $libro['autor'] ?? '') }}">
</label>
<br><br>

<label>
    Título:
    <br>
    <input type="text" name="titulo" value="{{ old('titulo', $libro['titulo'] ?? '') }}">
</label>
<br><br>

<br><br>
<button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
<br><br>
</form>

@endsection
