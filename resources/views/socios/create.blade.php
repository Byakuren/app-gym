@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Crear Socio</h2>

    <form action="{{ route('socios.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Documento</label>
            <input type="text" name="documento" class="form-control" value="{{ old('documento') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha alta</label>
            <input type="date" name="fecha_alta" class="form-control" value="{{ old('fecha_alta') }}">
        </div>

        <div class="form-check mb-3">
            {{-- Importante: enviar 0 cuando el checkbox está destildado --}}
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" class="form-check-input" value="1" {{ old('activo') ? 'checked' : '' }}>
            <label class="form-check-label">Activo</label>
        </div>

        <button class="btn btn-success">Guardar</button>

    </form>

</div>

@endsection