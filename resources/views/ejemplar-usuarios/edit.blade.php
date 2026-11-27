@extends('layouts.app')

@section('content')
    <h1>Editar registro de ejemplar y usuario</h1>

    @if (!is_array($usuarios) || !is_array($ejemplares) || !is_array($ejemplarUsuario))
        <div class="alert alert-danger" role="alert">No se pudieron cargar los datos desde la API.</div>
    @else
        <form action="{{ route('ejemplar-usuarios.update', $ejemplarUsuario['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="usuario_id" class="form-label fw-bold">Usuario</label>
                <select name="usuario_id" id="usuario_id" class="form-select" required>
                    <option value="">Seleccione un usuario</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario['id'] }}" @selected((string) old('usuario_id', $ejemplarUsuario['usuario_id']) === (string) $usuario['id'])>
                            {{ $usuario['nombre'] }} (ID: {{ $usuario['id'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="ejemplar_id" class="form-label fw-bold">Ejemplar</label>
                <select name="ejemplar_id" id="ejemplar_id" class="form-select" required>
                    <option value="">Seleccione un ejemplar</option>
                    @foreach ($ejemplares as $ejemplar)
                        <option value="{{ $ejemplar['id'] }}" @selected((string) old('ejemplar_id', $ejemplarUsuario['ejemplar_id']) === (string) $ejemplar['id'])>
                            {{ $ejemplar['codigo'] }} - {{ $ejemplar['localizacion'] }} (ID: {{ $ejemplar['id'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="fecha" class="form-label fw-bold">Fecha</label>
                <input type="date" name="fecha" id="fecha" class="form-control"
                    value="{{ old('fecha', $ejemplarUsuario['fecha']) }}" required>
            </div>

            <button type="submit" class="btn btn-outline-success btn-sm">Guardar cambios</button>
        </form>
    @endif
@endsection
