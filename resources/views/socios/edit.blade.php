@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Editar Socio</h2>

    <form action="{{ route('socios.update', $socio) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $socio->nombre) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Documento</label>
            <input type="text" name="documento" class="form-control" value="{{ old('documento', $socio->documento) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $socio->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $socio->telefono) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', $socio->fecha_nacimiento) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha alta</label>
            <input type="date" name="fecha_alta" class="form-control" value="{{ old('fecha_alta', $socio->fecha_alta) }}">
        </div>

        <div class="form-check mb-3">
            {{-- Campo oculto envía 0 si el checkbox está destildado --}}
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" class="form-check-input" value="1"
                   {{ old('activo', $socio->activo) ? 'checked' : '' }}>
            <label class="form-check-label">Activo</label>
        </div>

        <button class="btn btn-success">Actualizar</button>

    </form>

</div>

@endsection