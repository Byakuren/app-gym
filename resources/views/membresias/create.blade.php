@extends('layouts.app')

@section('content')

<h2>Crear Membresía</h2>

<form action="{{ route('membresias.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Tipo</label>

        <select name="tipo" class="form-select">
            <option value="mensual">Mensual</option>
            <option value="trimestral">Trimestral</option>
            <option value="anual">Anual</option>
            <option value="clase suelta">Clase Suelta</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Cantidad de clases</label>
        <input type="number" name="cantidad_clases" class="form-control">
    </div>

    <button class="btn btn-success">
        Guardar
    </button>

</form>

@endsection