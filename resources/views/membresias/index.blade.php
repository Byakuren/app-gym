@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Membresías</h2>

    <a href="{{ route('membresias.create') }}"
       class="btn btn-primary">
        Nueva Membresía
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Precio</th>
            <th>Cantidad Clases</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($membresias as $membresia)

        <tr>
            <td>{{ $membresia->id }}</td>
            <td>{{ $membresia->tipo }}</td>
            <td>${{ $membresia->precio }}</td>
            <td>{{ $membresia->cantidad_clases }}</td>

            <td>
                <a href="{{ route('membresias.edit', $membresia) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('membresias.destroy', $membresia) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar membresía?')">
                        Eliminar
                    </button>

                </form>
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection