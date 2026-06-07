@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Instructores</h2>

    <a href="{{ route('instructores.create') }}" class="btn btn-primary">
        Nuevo Instructor
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Especialidad</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($instructores as $instructor)

        <tr>
            <td>{{ $instructor->id }}</td>
            <td>{{ $instructor->nombre }}</td>
            <td>{{ $instructor->especialidad }}</td>
            <td>{{ $instructor->email }}</td>
            <td>{{ $instructor->telefono }}</td>

            <td>
                @if($instructor->activo)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-danger">Inactivo</span>
                @endif
            </td>

            <td>

                <a href="{{ route('instructores.edit', $instructor) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('instructores.destroy', $instructor) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar instructor?')">
                        Eliminar
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection