@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del libro</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Editorial</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Título</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">ID de imagen</th>
                </tr>
            </thead>
            <tbody>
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
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
