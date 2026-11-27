@extends('layouts.app')

@section('content')
    <h1>Crear libro</h1>

    <form action="{{ route('libros.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Código:
            <br>
            <input type="text" name="codigo">
        </label>
        <br><br>

        <label>
            Editorial:
            <br>
            <input type="text" name="editorial">
        </label>
        <br><br>

        <label>
            Autor:
            <br>
            <input type="text" name="autor">
        </label>
        <br><br>

        <label>
            Título:
            <br>
            <input type="text" name="titulo">
        </label>
        <br><br>

        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="file" name="imagen" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
