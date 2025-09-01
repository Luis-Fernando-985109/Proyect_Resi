<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold text-center mb-6">Crear Cuenta</h2>

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-4">
            <label class="block">Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full p-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block">Correo</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full p-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block">Contraseña</label>
            <input type="password" name="password" required class="w-full p-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" required class="w-full p-2 border rounded">
        </div>
        <button class="w-full bg-green-600 text-white py-2 rounded">Registrarme</button>
    </form>

    <p class="mt-4 text-center">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-indigo-600">Inicia sesión aquí</a>
    </p>
</div>

</body>
</html>
