@extends('layouts.app')

@section('content')

<h2>Editar Asistencia</h2>

<form action="{{ route('asistencias.update', $asistencia) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Socio</label>
        <select name="socio_id" class="form-select">
            @foreach($socios as $socio)
                <option value="{{ $socio->id }}"
                    {{ old('socio_id', $asistencia->socio_id) == $socio->id ? 'selected' : '' }}>
                    {{ $socio->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Clase</label>
        <select name="clase_id" class="form-select">
            @foreach($clases as $clase)
                <option value="{{ $clase->id }}"
                    {{ old('clase_id', $asistencia->clase_id) == $clase->id ? 'selected' : '' }}>
                    {{ $clase->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Entrada</label>
        <input type="datetime-local" name="hora_entrada" class="form-control"
               value="{{ old('hora_entrada', $asistencia->hora_entrada ? \Carbon\Carbon::parse($asistencia->hora_entrada)->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Salida</label>
        <input type="datetime-local" name="hora_salida" class="form-control"
               value="{{ old('hora_salida', $asistencia->hora_salida ? \Carbon\Carbon::parse($asistencia->hora_salida)->format('Y-m-d\TH:i') : '') }}">
    </div>

    <button class="btn btn-success">Actualizar</button>

</form>

@endsection