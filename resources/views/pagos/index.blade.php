@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Pagos</h2>

    <a href="{{ route('pagos.create') }}" class="btn btn-primary">
        Nuevo Pago
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Inscripción</th>
            <th>Monto</th>
            <th>Fecha Pago</th>
            <th>Medio Pago</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($pagos as $pago)

        <tr>
            <td>{{ $pago->id }}</td>
            <td>{{ $pago->inscripcion->socio->nombre ?? 'N/A' }} - #{{ $pago->inscripcion_id }}</td>
            <td>${{ $pago->monto }}</td>
            <td>{{ $pago->fecha_pago }}</td>
            <td>{{ $pago->medio_pago }}</td>

            <td>
                <a href="{{ route('pagos.edit', $pago) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection