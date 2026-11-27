@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de libros</h1>

        <div>
            <a href="{{ route('libros.create') }}" class="btn btn-outline-success btn-sm">Nuevo libro</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Código</th>
                    <th>Editorial</th>
                    <th>Autor</th>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>ID de imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if (!is_array($libros))
                    <tr>
                        <td colspan="7">
                            <div class="alert alert-danger mb-0" role="alert">No se pudieron cargar los libros desde la API.</div>
                        </td>
                    </tr>
                @elseif (empty($libros))
                    <tr>
                        <td colspan="7" class="text-center">No hay libros registrados.</td>
                    </tr>
                @else
                    @foreach ($libros as $libro)
                        <tr>
                            <td>{{ $libro['codigo'] }}</td>
                            <td>{{ $libro['editorial'] }}</td>
                            <td>{{ $libro['autor'] }}</td>
                            <td>{{ $libro['titulo'] }}</td>
                            <td>
                                @if (!empty($libro['imagen_url']))
                                    <img src="{{ $libro['imagen_url'] }}" alt="{{ $libro['titulo'] }}" width="100">
                                @endif
                            </td>
                            <td>{{ $libro['imagen_public_id'] }}</td>
                            <td>
                                <a href="{{ route('libros.show', $libro['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                                <a href="{{ route('libros.edit', $libro['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('libros.destroy', $libro['id']) }}" method="POST"
                                    style="display: inline-block;"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este libro?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
@endsection
