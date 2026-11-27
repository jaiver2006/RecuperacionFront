@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de ejemplares</h1>

        <div>
            <a href="{{ route('ejemplares.create') }}" class="btn btn-outline-success btn-sm">Nuevo ejemplar</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Localización</th>
                    <th>ID del libro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ejemplares as $ejemplar)
                    <tr>
                        <td>{{ $ejemplar['id'] }}</td>
                        <td>{{ $ejemplar['codigo'] }}</td>
                        <td>{{ $ejemplar['localizacion'] }}</td>
                        <td>{{ $ejemplar['id_libro'] }}</td>
                        <td>
                            <a href="{{ route('ejemplares.show', $ejemplar['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                            <a href="{{ route('ejemplares.edit', $ejemplar['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('ejemplares.destroy', $ejemplar['id']) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('¿Estás seguro de eliminar este ejemplar?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
