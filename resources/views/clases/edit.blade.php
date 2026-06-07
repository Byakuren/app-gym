@extends('layouts.app')

@section('content')

<h2>Editar Clase</h2>

<form action="{{ route('clases.update', $clase) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $clase->nombre) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <input type="text" name="tipo" class="form-control" value="{{ old('tipo', $clase->tipo) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Instructor</label>
        <select name="instructor_id" class="form-select">
            <option value="">Seleccione un instructor</option>
            @foreach($instructores as $instructor)
                <option value="{{ $instructor->id }}"
                    {{ old('instructor_id', $clase->instructor_id) == $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Procesar el valor guardado --}}
    @php
        // Separar "Lunes, Miércoles - 08:00" en días y horario
        $partes = explode(' - ', $clase->dias_horario);
        $diasGuardados = isset($partes[0]) ? explode(', ', $partes[0]) : [];
        $horarioGuardado = $partes[1] ?? '';
        // Si hay old, usamos esos para mantener la selección tras error
        $diasSeleccionados = old('dias', $diasGuardados);
        $horarioSeleccionado = old('horario', $horarioGuardado);
    @endphp

    {{-- Días de la semana --}}
    <div class="mb-3">
        <label class="form-label">Días</label>
        @foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $dia)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="dias[]" value="{{ $dia }}"
                       id="edit_dia_{{ $dia }}"
                       {{ in_array($dia, $diasSeleccionados) ? 'checked' : '' }}>
                <label class="form-check-label" for="edit_dia_{{ $dia }}">{{ $dia }}</label>
            </div>
        @endforeach
    </div>

    {{-- Horario --}}
    <div class="mb-3">
        <label class="form-label">Horario</label>
        <input type="time" name="horario" class="form-control" value="{{ $horarioSeleccionado }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Cupo Máximo</label>
        <input type="number" name="cupo_maximo" class="form-control"
               value="{{ old('cupo_maximo', $clase->cupo_maximo) }}">
    </div>

    <button class="btn btn-success">Actualizar</button>

</form>

@endsection