@extends('layouts.app')

@section('content')

<div class="text-center mt-5">
    <h1>Bienvenido, {{ Auth::user()->name }}</h1>
    <p class="lead">Sistema de Gestión del Gimnasio</p>
    <hr class="my-4">

    <div class="row justify-content-center mt-4">
        <div class="col-md-3 mb-3">
            <a href="{{ route('socios.index') }}" class="btn btn-outline-primary btn-lg w-100">
                👥 Socios
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('membresias.index') }}" class="btn btn-outline-success btn-lg w-100">
                💳 Membresías
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('instructores.index') }}" class="btn btn-outline-info btn-lg w-100">
                🧑‍🏫 Instructores
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('clases.index') }}" class="btn btn-outline-warning btn-lg w-100">
                🏋️ Clases
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('inscripciones.index') }}" class="btn btn-outline-danger btn-lg w-100">
                📋 Inscripciones
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('asistencias.index') }}" class="btn btn-outline-secondary btn-lg w-100">
                ✅ Asistencias
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('pagos.index') }}" class="btn btn-outline-dark btn-lg w-100">
                💰 Pagos
            </a>
        </div>
    </div>
</div>

@endsection