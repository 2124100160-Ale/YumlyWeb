<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yumly - Food & Taste</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --yumly-yellow: #FFC107; }
        body { background-color: #f8f9fa; }
        .bg-yumly-dark { background-color: #1a1d20 !important; }
        
        /* Estilo para el enlace activo */
        .nav-link.active-yumly {
            background-color: var(--yumly-yellow) !important;
            color: #000 !important;
            border-radius: 8px;
            font-weight: bold;
        }
        .navbar-brand span { color: var(--yumly-yellow); }
        .nav-link:hover { color: var(--yumly-yellow) !important; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-yumly-dark shadow-lg py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="/">
            <i class="bi bi-egg-fried text-warning"></i> <span>Y</span>umly
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto text-uppercase small fw-bold">
                <li class="nav-item px-2">
                    <a class="nav-link {{ request()->is('/') ? 'active-yumly' : '' }}" href="/">Inicio</a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link {{ request()->is('nosotros') ? 'active-yumly' : '' }}" href="/nosotros">Nosotros</a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link {{ request()->is('catalogo*') ? 'active-yumly' : '' }}" href="/catalogo">Catálogo</a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link {{ request()->is('contacto') ? 'active-yumly' : '' }}" href="/contacto">Contacto</a>
                </li>
            </ul>
            
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <a href="{{ route('carrito.index') }}" class="btn btn-warning fw-bold d-flex align-items-center shadow-sm">
                        <i class="bi bi-cart-fill me-2"></i> CARRITO
                        @if(session('carrito') && count(session('carrito')) > 0)
                            <span class="badge bg-danger ms-2 rounded-pill">
                                {{ array_sum(array_column(session('carrito'), 'cantidad')) }}
                            </span>
                        @endif
                    </a>
                </li>

                @if(session('user_token'))
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pedidos.index') }}">Mis Pedidos</a>
    </li>
@endif

                @if(session()->has('user_token'))
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
            Hola, {{ session('user_data')['nombres'] ?? 'Usuario' }}
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('perfil') }}">Mi Perfil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Cerrar Sesión</a></li>
        </ul>
    </li>
@else
    <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">LOGIN</a>
    </li>
    <li class="nav-item">
        <a class="nav-link btn btn-outline-warning" href="{{ route('registro') }}">REGISTRO</a>
    </li>
@endif
            </ul>
        </div>
    </div>
</nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-white border-top py-5 mt-5">
        <div class="container text-center">
            <p class="text-muted mb-0">© 2026 <span class="fw-bold text-dark">Yumly</span> - Sabor que conecta.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

