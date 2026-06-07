@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>Socios</h2>
        <a href="{{ route('socios.create') }}" class="btn btn-primary">
            Nuevo Socio
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($socios as $socio)
            <tr>
                <td>{{ $socio->id }}</td>
                <td>{{ $socio->nombre }}</td>
                <td>{{ $socio->documento }}</td>
                <td>{{ $socio->email }}</td>
                <td>{{ $socio->telefono }}</td>
                <td>
                    @if($socio->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-danger">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('socios.edit', $socio) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('socios.destroy', $socio) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar socio?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection