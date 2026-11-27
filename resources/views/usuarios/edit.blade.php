@extends('layouts.app')

@section('content')

<h1>Editar usuario</h1>

<form action="{{ route('usuarios.update', $usuario['id']) }}" method="POST">

@csrf
@method('PUT')

<label>
    Nombre:
    <br>
    <input type="text" name="nombre" value="{{ old('nombre', $usuario['nombre'] ?? '') }}">
</label>
<br><br>

<label>
    Cédula:
    <br>
    <input type="text" name="cedula" value="{{ old('cedula', $usuario['cedula'] ?? '') }}">
</label>
<br><br>

<label>
    Correo:
    <br>
    <input type="text" name="correo" value="{{ old('correo', $usuario['correo'] ?? '') }}">
</label>
<br><br>

<label>
    Celular:
    <br>
    <input type="text" name="celular" value="{{ old('celular', $usuario['celular'] ?? '') }}">
</label>
<br><br>

<br><br>
<button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
<br><br>
</form>

@endsection
