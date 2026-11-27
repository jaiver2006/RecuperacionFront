@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de usuarios</h1>

        <div>
            <a href="{{ route('usuarios.create') }}" class="btn btn-outline-success btn-sm">Nuevo usuario</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Correo</th>
                    <th>Celular</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if (!is_array($usuarios))
                    <tr>
                        <td colspan="6">
                            <div class="alert alert-danger mb-0" role="alert">No se pudieron cargar los usuarios desde la API.</div>
                        </td>
                    </tr>
                @elseif (empty($usuarios))
                    <tr>
                        <td colspan="6" class="text-center">No hay usuarios registrados.</td>
                    </tr>
                @else
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario['id'] }}</td>
                            <td>{{ $usuario['nombre'] }}</td>
                            <td>{{ $usuario['cedula'] }}</td>
                            <td>{{ $usuario['correo'] }}</td>
                            <td>{{ $usuario['celular'] }}</td>
                            <td>
                                <a href="{{ route('usuarios.show', $usuario['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                                <a href="{{ route('usuarios.edit', $usuario['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('usuarios.destroy', $usuario['id']) }}" method="POST"
                                    style="display: inline-block;"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">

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
