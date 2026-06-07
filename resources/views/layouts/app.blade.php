<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gimnasio App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Gimnasio
        </a>

        <div class="collapse navbar-collapse">

            <ul class="navbar-nav me-auto">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('socios.index') }}">
            Socios
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('membresias.index') }}">
            Membresías
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('instructores.index') }}">
            Instructores
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('clases.index') }}">
            Clases
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('inscripciones.index') }}">
            Inscripciones
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('asistencias.index') }}">
            Asistencias
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('pagos.index') }}">
            Pagos
        </a>
    </li>

</ul>

            <span class="text-white me-3">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>