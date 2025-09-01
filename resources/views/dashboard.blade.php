<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold">Bienvenido {{ Auth::user()->name }}</h1>
        <p class="mt-2">!!!Has iniciado sesión con éxito¡¡¡</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="bg-red-600 text-white py-2 px-4 rounded">Cerrar sesión</button>
        </form>
    </div>

</body>
</html>
