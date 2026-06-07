<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gimnasio App</title>

    {{-- Tailwind CDN (simula el entorno de Breeze) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8 text-center">

        <h1 class="text-2xl font-semibold text-gray-800 mb-2">
            🏋️ Gimnasio App
        </h1>
        <p class="text-sm text-gray-600 mb-6">
            Sistema de Gestión para tu Gimnasio
        </p>

        <div class="space-y-4">
            <a href="{{ route('login') }}"
               class="block w-full px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-white text-sm uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Iniciar Sesión
            </a>

            <a href="{{ route('register') }}"
               class="block w-full px-4 py-3 bg-white border border-gray-300 rounded-md font-semibold text-gray-700 text-sm uppercase tracking-widest hover:bg-gray-50 focus:bg-gray-50 active:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Registrarse
            </a>
        </div>

    </div>

</body>
</html>