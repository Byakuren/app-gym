@extends('layouts.app')

@section('content')

<h2>Registrar Asistencia</h2>

<form action="{{ route('asistencias.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Socio</label>

        <select name="socio_id" class="form-select">

            @foreach($socios as $socio)
                <option value="{{ $socio->id }}">
                    {{ $socio->nombre }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Clase</label>

        <select name="clase_id" class="form-select">

            @foreach($clases as $clase)
                <option value="{{ $clase->id }}">
                    {{ $clase->nombre }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Entrada</label>
        <input type="datetime-local" name="hora_entrada" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Salida</label>
        <input type="datetime-local" name="hora_salida" class="form-control">
    </div>

    <button class="btn btn-success">
        Guardar
    </button>

</form>

@endsection