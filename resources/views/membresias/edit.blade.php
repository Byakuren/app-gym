@extends('layouts.app')

@section('content')

<h2>Editar Membresía</h2>

<form action="{{ route('membresias.update', $membresia) }}" method="POST">

    @csrf
    @method('PUT')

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

        <input type="number"
               step="0.01"
               name="precio"
               class="form-control"
               value="{{ $membresia->precio }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Cantidad clases</label>

        <input type="number"
               name="cantidad_clases"
               class="form-control"
               value="{{ $membresia->cantidad_clases }}">
    </div>

    <button class="btn btn-success">
        Actualizar
    </button>

</form>

@endsection