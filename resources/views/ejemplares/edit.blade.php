@extends('layouts.app')

@section('content')
    <h1>Editar ejemplar</h1>

    <form action="{{ route('ejemplares.update', $ejemplar['id']) }}" method="POST">

        @csrf
        @method('PUT')

        <label>
            Código:
            <br>
            <input type="text" name="codigo" value="{{ old('codigo', $ejemplar['codigo'] ?? '') }}">
        </label>
        <br><br>

        <label>
            Localización:
            <br>
            <input type="text" name="localizacion" value="{{ old('localizacion', $ejemplar['localizacion'] ?? '') }}">
        </label>
        <br><br>

        <select name="id_libro" id="id_libro" class="form-select" required>
            <option value="">Seleccione un libro</option>
            @foreach ($libros as $libro)
                <option value="{{ $libro['id'] }}" @selected((string) old('id_libro', $ejemplar['id_libro'] ?? '') === (string) $libro['id'])>
                    {{ $libro['titulo'] }} (ID: {{ $libro['id'] }})
                </option>
            @endforeach
        </select>
        <br><br>
        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
