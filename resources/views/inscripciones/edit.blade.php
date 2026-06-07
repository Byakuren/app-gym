@extends('layouts.app')

@section('content')

<h2>Editar Inscripción</h2>

<form action="{{ route('inscripciones.update', $inscripcion) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Socio</label>
        <select name="socio_id" class="form-select">
            @foreach($socios as $socio)
                <option value="{{ $socio->id }}"
                    {{ old('socio_id', $inscripcion->socio_id) == $socio->id ? 'selected' : '' }}>
                    {{ $socio->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Membresía</label>
        <select name="membresia_id" class="form-select">
            @foreach($membresias as $membresia)
                <option value="{{ $membresia->id }}"
                    {{ old('membresia_id', $inscripcion->membresia_id) == $membresia->id ? 'selected' : '' }}>
                    {{ $membresia->tipo }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha Inicio</label>
        <input type="date" name="fecha_inicio" class="form-control"
               value="{{ old('fecha_inicio', $inscripcion->fecha_inicio) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha Vencimiento</label>
        <input type="date" name="fecha_vencimiento" class="form-control"
               value="{{ old('fecha_vencimiento', $inscripcion->fecha_vencimiento) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            <option value="activa" {{ old('estado', $inscripcion->estado) == 'activa' ? 'selected' : '' }}>Activa</option>
            <option value="vencida" {{ old('estado', $inscripcion->estado) == 'vencida' ? 'selected' : '' }}>Vencida</option>
            <option value="cancelada" {{ old('estado', $inscripcion->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
        </select>
    </div>

    <button class="btn btn-success">Actualizar</button>

</form>

@endsection