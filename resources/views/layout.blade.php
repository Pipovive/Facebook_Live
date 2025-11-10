<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/1828/1828774.png">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand, .nav-link, .navbar-text {
            color: #fff !important;
        }
        .sidebar {
            width: 220px;
            position: fixed;
            top: 56px; /* altura del header */
            bottom: 0;
            left: 0;
            padding: 1rem;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
        }
        .sidebar a {
            display: block;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 5px;
            color: #333;
            text-decoration: none;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #0d6efd;
            color: #fff;
        }
        .content {
            margin-left: 240px;
            padding: 2rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>

    @livewireStyles
    @stack('styles')
</head>

<body>
    <!-- 🔷 Header -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard')}}">AdminPanel</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Cerrar sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 🧭 Sidebar -->
    <div class="sidebar">
        <h6 class="text-muted text-uppercase fw-bold mb-3">Menú</h6>
        <a href="{{ route('livewire.categories') ?? '#' }}">Categorías</a>
        <a href="{{ route('livewire.posts') ?? '#' }}">Posts</a>
        <a href="{{ route('livewire.tags') ?? '#' }}">Tags</a>
        <a href="#">Usuarios</a>
    </div>

    <!-- 📦 Contenido -->
    <main class="content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
