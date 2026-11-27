@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del paciente</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Código</th>
                    <th scope="col">Localización</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $ejemplar['id'] }}</td>
                    <td>{{ $ejemplar['codigo'] }}</td>
                    <td>{{ $ejemplar['localizacion'] }}</td>
                </tr>
            </tbody>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
