@extends('layouts.app')

@section('content')
    <h1>Crear Ejemplar</h1>

    <form action="{{ route('ejemplares.store') }}" method="POST">

        @csrf

        <label>
            código:
            <br>
            <input type="text" name="codigo">
        </label>
        <br><br>

        <label>
            localización:
            <br>
            <input type="text" name="localizacion">
        </label>
        <br><br>

        <div class="mb-3">
            <label class="form-label fw-bold">
                libro
            </label>
            <select name="id_libro" id="id_libro" class="form-select" required>
                <option value="">Seleccione un libro</option>
                @foreach ($libros as $libro)
                    <option value="{{ $libro['id'] }}" @selected((string) old('id_libro') === (string) $libro['id'])>
                        {{ $libro['titulo'] }} (ID: {{ $libro['id'] }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
