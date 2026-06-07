@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Inscripciones</h2>

    <a href="{{ route('inscripciones.create') }}" class="btn btn-primary">
        Nueva Inscripción
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Socio</th>
            <th>Membresía</th>
            <th>Fecha Inicio</th>
            <th>Fecha Vencimiento</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($inscripciones as $inscripcion)

        <tr>
            <td>{{ $inscripcion->id }}</td>
            <td>{{ $inscripcion->socio->nombre }}</td>
            <td>{{ $inscripcion->membresia->tipo }}</td>
            <td>{{ $inscripcion->fecha_inicio }}</td>
            <td>{{ $inscripcion->fecha_vencimiento }}</td>
            <td>{{ $inscripcion->estado }}</td>

            <td>

                <a href="{{ route('inscripciones.edit', $inscripcion) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('inscripciones.destroy', $inscripcion) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar inscripción?')">
                        Eliminar
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection