@extends('layouts.app')

@section('content')

<h2>Crear Inscripción</h2>

<form action="{{ route('inscripciones.store') }}" method="POST">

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
        <label class="form-label">Membresía</label>

        <select name="membresia_id" class="form-select">

            @foreach($membresias as $membresia)
                <option value="{{ $membresia->id }}">
                    {{ $membresia->tipo }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha Inicio</label>
        <input type="date" name="fecha_inicio" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha Vencimiento</label>
        <input type="date" name="fecha_vencimiento" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Estado</label>

        <select name="estado" class="form-select">
            <option value="activa">Activa</option>
            <option value="vencida">Vencida</option>
            <option value="cancelada">Cancelada</option>
        </select>
    </div>

    <button class="btn btn-success">
        Guardar
    </button>

</form>

@endsection