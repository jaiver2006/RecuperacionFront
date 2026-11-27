@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Ejemplares por usuario</h1>

        <div>
            <a href="{{ route('ejemplar-usuarios.create') }}" class="btn btn-outline-success btn-sm">Nuevo registro</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>ID del usuario</th>
                    <th>ID del ejemplar</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if (!is_array($ejemplarUsuarios))
                    <tr>
                        <td colspan="5">
                            <div class="alert alert-danger mb-0" role="alert">No se pudieron cargar los registros desde la API.</div>
                        </td>
                    </tr>
                @elseif (empty($ejemplarUsuarios))
                    <tr>
                        <td colspan="5" class="text-center">No hay registros.</td>
                    </tr>
                @else
                    @foreach ($ejemplarUsuarios as $ejemplarUsuario)
                        <tr>
                            <td>{{ $ejemplarUsuario['id'] }}</td>
                            <td>{{ $ejemplarUsuario['usuario_id'] }}</td>
                            <td>{{ $ejemplarUsuario['ejemplar_id'] }}</td>
                            <td>{{ $ejemplarUsuario['fecha'] }}</td>
                            <td>
                                <a href="{{ route('ejemplar-usuarios.show', $ejemplarUsuario['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                                <a href="{{ route('ejemplar-usuarios.edit', $ejemplarUsuario['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('ejemplar-usuarios.destroy', $ejemplarUsuario['id']) }}" method="POST"
                                    style="display: inline-block;"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">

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
