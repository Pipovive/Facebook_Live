<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Facebook Admin' }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @livewireStyles
    @stack('styles')

    <style>
        body {
            background-color: #f0f2f5;
            font-family: "Segoe UI", Helvetica, Arial, sans-serif;
        }

        /* 🔷 Header estilo Facebook */
        .navbar {
            background-color: #1877f2;
            height: 56px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: #fff;
            font-weight: bold;
            font-size: 1.5rem;
        }
        .navbar .form-control {
            border-radius: 50px;
            font-size: 14px;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
        }

        /* 🧭 Sidebar */
        .sidebar {
            position: fixed;
            top: 56px;
            bottom: 0;
            left: 0;
            width: 250px;
            background-color: #fff;
            padding-top: 1rem;
            border-right: 1px solid #ddd;
            overflow-y: auto;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            border-radius: 8px;
            color: #050505;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s;
        }
        .sidebar a:hover {
            background-color: #e4e6eb;
        }
        .sidebar i {
            font-size: 20px;
            margin-right: 10px;
            color: #1877f2;
        }

        /* 📦 Contenido */
        .content {
            margin-left: 270px;
            padding: 80px 20px 20px;
        }

        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .content {
                margin-left: 0;
                padding-top: 80px;
            }
        }

        /* Header dentro del contenido */
        .page-header {
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- 🔵 Header -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-facebook"></i> Admin
            </a>

            <form class="d-none d-md-flex ms-3 w-50">
                <input type="search" class="form-control form-control-sm" placeholder="Buscar en el panel...">
            </form>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <a class="nav-link" href="#"><i class="bi bi-bell-fill"></i></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=Admin" alt="avatar" class="rounded-circle me-2" width="32" height="32">
                        <span class="fw-semibold">Admin</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Perfil</a></li>
                        <li><a class="dropdown-item" href="#">Configuración</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#">Cerrar sesión</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- 🧭 Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('dashboard') ?? '#' }}"><i class="bi bi-house-door-fill"></i> Inicio</a>
        <a href="#"><i class="bi bi-folder-fill"></i> Categorías</a>
        <a href="#"><i class="bi bi-journal-text"></i> Publicaciones</a>
        <a href="#"><i class="bi bi-tag-fill"></i> Etiquetas</a>
        <a href="#"><i class="bi bi-people-fill"></i> Usuarios</a>
    </aside>

    <!-- 📦 Contenido -->
    <main class="content">
        @isset($header)
            <div class="page-header">
                {{ $header }}
            </div>
        @endisset

        {{ $slot }}
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
