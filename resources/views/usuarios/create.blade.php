@extends('layouts.app')

@section('content')
    <h1>Crear usuario</h1>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuarios.store') }}" method="POST">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        </label>
        <br><br>

        <label>
            Cédula:
            <br>
            <input type="text" name="cedula" value="{{ old('cedula') }}" required>
        </label>
        <br><br>

        <label>
            Correo:
            <br>
            <input type="email" name="correo" value="{{ old('correo') }}" required>
        </label>
        <br><br>

        <label>
            Celular:
            <br>
            <input type="text" name="celular" value="{{ old('celular') }}" required>
        </label>
        <br><br>

        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
