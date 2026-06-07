@extends('layouts.app')

@section('content')

<h2>Editar Pago</h2>

<form action="{{ route('pagos.update', $pago) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Inscripción</label>
        <select name="inscripcion_id" id="inscripcion_id" class="form-select">
            <option value="">Seleccione una inscripción</option>
            @foreach($inscripciones as $inscripcion)
                <option value="{{ $inscripcion->id }}"
                        data-precio="{{ $inscripcion->membresia->precio }}"
                        {{ old('inscripcion_id', $pago->inscripcion_id) == $inscripcion->id ? 'selected' : '' }}>
                    {{ $inscripcion->socio->nombre }} - {{ $inscripcion->membresia->tipo }} (#{{ $inscripcion->id }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Monto</label>
        <input type="number" step="0.01" name="monto" id="monto" class="form-control"
               value="{{ old('monto', $pago->monto) }}" readonly>
        <small class="text-muted">El monto se asigna automáticamente según la membresía.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha Pago</label>
        <input type="date" name="fecha_pago" class="form-control"
               value="{{ old('fecha_pago', $pago->fecha_pago) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Medio Pago</label>
        <select name="medio_pago" class="form-select">
            <option value="efectivo" {{ old('medio_pago', $pago->medio_pago) == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
            <option value="transferencia" {{ old('medio_pago', $pago->medio_pago) == 'transferencia' ? 'selected' : '' }}>Transferencia</option>
            <option value="tarjeta" {{ old('medio_pago', $pago->medio_pago) == 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
        </select>
    </div>

    <button class="btn btn-success">Actualizar</button>

</form>

<script>
    document.getElementById('inscripcion_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var precio = selectedOption.getAttribute('data-precio');
        document.getElementById('monto').value = precio ? precio : '';
    });

    // Al cargar, si hay una opción seleccionada, mostrar el precio correspondiente
    window.addEventListener('DOMContentLoaded', function() {
        var select = document.getElementById('inscripcion_id');
        if (select.value) {
            var selectedOption = select.options[select.selectedIndex];
            var precio = selectedOption.getAttribute('data-precio');
            // Solo actualizar si el monto actual no coincide con el precio (evitar pisar cambios manuales)
            if (precio && document.getElementById('monto').value != precio) {
                document.getElementById('monto').value = precio;
            }
        }
    });
</script>

@endsection