@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del usuario</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Cédula</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Celular</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $usuario['id'] }}</td>
                    <td>{{ $usuario['nombre'] }}</td>
                    <td>{{ $usuario['cedula'] }}</td>
                    <td>{{ $usuario['correo'] }}</td>
                    <td>{{ $usuario['celular'] }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
