@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Clases</h2>
    <a href="{{ route('clases.create') }}" class="btn btn-primary">
        Nueva Clase
    </a>
</div>

{{-- Ya no se muestran los mensajes aquí, lo hace el layout global --}}

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Instructor</th>
            <th>Horario</th>
            <th>Cupo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clases as $clase)
        <tr>
            <td>{{ $clase->id }}</td>
            <td>{{ $clase->nombre }}</td>
            <td>{{ $clase->tipo }}</td>
            <td>{{ $clase->instructor->nombre ?? 'Sin instructor' }}</td>
            <td>{{ $clase->dias_horario }}</td>
            <td>{{ $clase->cupo_maximo }}</td>
            <td>
                <a href="{{ route('clases.edit', $clase) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('clases.destroy', $clase) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar clase?')">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection