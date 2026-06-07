@extends('layouts.app')

@section('content')

<h2>Crear Clase</h2>

<form action="{{ route('clases.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <input type="text" name="tipo" class="form-control" value="{{ old('tipo') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Instructor</label>
        <select name="instructor_id" class="form-select">
            <option value="">Seleccione un instructor</option>
            @foreach($instructores as $instructor)
                <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Días de la semana --}}
    <div class="mb-3">
        <label class="form-label">Días</label>
        @php
            $diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        @endphp
        @foreach($diasSemana as $dia)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="dias[]" value="{{ $dia }}"
                       id="dia_{{ $dia }}" {{ in_array($dia, old('dias', [])) ? 'checked' : '' }}>
                <label class="form-check-label" for="dia_{{ $dia }}">{{ $dia }}</label>
            </div>
        @endforeach
    </div>

    {{-- Horario --}}
    <div class="mb-3">
        <label class="form-label">Horario</label>
        <input type="time" name="horario" class="form-control" value="{{ old('horario') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Cupo Máximo</label>
        <input type="number" name="cupo_maximo" class="form-control" value="{{ old('cupo_maximo') }}">
    </div>

    <button class="btn btn-success">Guardar</button>

</form>

@endsection