@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4 text-success">Detalles del registro</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">ID del usuario</th>
                        <th scope="col">ID del ejemplar</th>
                        <th scope="col">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $ejemplarUsuario['id'] }}</td>
                        <td>{{ $ejemplarUsuario['usuario_id'] }}</td>
                        <td>{{ $ejemplarUsuario['ejemplar_id'] }}</td>
                        <td>{{ $ejemplarUsuario['fecha'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ route('ejemplar-usuarios.index') }}" class="btn btn-secondary btn-sm">Volver</a>
    </div>
@endsection
