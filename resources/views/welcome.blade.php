<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>System Gamer</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-primary text-white">

    {{-- Navbar solo con login y registro --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid d-flex justify-content-end">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-light me-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary me-2">Iniciar sesión</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-success">Registro</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    {{-- Contenido vacío en el centro --}}
    <div class="d-flex justify-content-center align-items-center vh-100">
        <h1 class="fw-bold text-muted">Bienvenido al sistema Gamer</h1>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
