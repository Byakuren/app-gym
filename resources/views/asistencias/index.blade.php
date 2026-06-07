@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Asistencias</h2>

    <a href="{{ route('asistencias.create') }}" class="btn btn-primary">
        Nueva Asistencia
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Socio</th>
            <th>Clase</th>
            <th>Hora Entrada</th>
            <th>Hora Salida</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($asistencias as $asistencia)

        <tr>
            <td>{{ $asistencia->id }}</td>
            <td>{{ $asistencia->socio->nombre }}</td>
            <td>{{ $asistencia->clase->nombre }}</td>
            <td>{{ $asistencia->hora_entrada }}</td>
            <td>{{ $asistencia->hora_salida }}</td>

            <td>
                <a href="{{ route('asistencias.edit', $asistencia) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection