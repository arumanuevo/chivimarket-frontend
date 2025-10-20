<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChiviMarket - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol/ol.css">
    <style>
        #address-suggestions {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 0.25rem;
            margin-top: -0.25rem;
        }
        #address-suggestions .list-group-item {
            cursor: pointer;
            padding: 0.5rem 1rem;
        }
        #address-suggestions .list-group-item:hover {
            background-color: #f8f9fa;
        }
    </style>
    @yield('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">ChiviMarket</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item" id="exploreBusinessesNavItem">
                        <a class="nav-link" href="{{ route('search.businesses') }}">Explorar Negocios</a>
                    </li>
                    <li class="nav-item" id="searchProductsNavItem">
                        <a class="nav-link" href="{{ route('search.products') }}">Buscar Productos</a>
                    </li>
                    <!-- Elementos para usuarios autenticados -->
                    <li class="nav-item" id="myBusinessesNavItem" style="display: none;">
                        <a class="nav-link" href="{{ route('businesses.index') }}">Mis Negocios</a>
                    </li>
                    <li class="nav-item" id="myProductsNavItem" style="display: none;">
                        <a class="nav-link" href="{{ route('products.index') }}">Mis Productos</a>
                    </li>
                    <li class="nav-item" id="subscriptionNavItem" style="display: none;">
                        <a class="nav-link" href="{{ route('subscription') }}">Suscripción</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <!-- Elementos para invitados -->
                    <li class="nav-item" id="loginNavItem">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                    </li>
                    <li class="nav-item" id="registerNavItem">
                        <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
                    </li>
                    <!-- Elementos para usuarios autenticados -->
                    <li class="nav-item" id="logoutNavItem" style="display: none;">
                        <a class="nav-link" href="#" id="logoutButton">Cerrar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        @yield('content')
    </div>
    <!-- Scripts al final del body -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/ol@v7.3.0/dist/ol.js"></script>
    <!-- Geocoder (Nominatim) -->
    <script src="https://cdn.jsdelivr.net/npm/geocoder-nominatim@1.0.0/dist/geocoder-nominatim.min.js"></script>
    @yield('scripts')
    <script>
    // Verificar si hay un token en localStorage al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        const token = localStorage.getItem('token');

        // Función para mostrar/ocultar elementos de forma segura
        function setDisplay(elementId, displayValue) {
            const element = document.getElementById(elementId);
            if (element) {
                element.style.display = displayValue;
            }
        }

        if (token) {
            // Mostrar opciones de usuario autenticado
            setDisplay('myBusinessesNavItem', 'block');
            setDisplay('myProductsNavItem', 'block');
            setDisplay('subscriptionNavItem', 'block');
            setDisplay('logoutNavItem', 'block');

            // Ocultar opciones de invitado
            setDisplay('loginNavItem', 'none');
            setDisplay('registerNavItem', 'none');
        } else {
            // Mostrar opciones de invitado
            setDisplay('loginNavItem', 'block');
            setDisplay('registerNavItem', 'block');

            // Ocultar opciones de usuario autenticado
            setDisplay('myBusinessesNavItem', 'none');
            setDisplay('myProductsNavItem', 'none');
            setDisplay('subscriptionNavItem', 'none');
            setDisplay('logoutNavItem', 'none');
        }
    });

    // Logout
    document.getElementById('logoutButton')?.addEventListener('click', async (e) => {
        e.preventDefault();
        const token = localStorage.getItem('token');
        try {
            const response = await fetch('https://chivimarket.arumasoft.com/api/logout', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            });
            if (response.ok) {
                localStorage.removeItem('token');
                window.location.href = '/';
            } else {
                alert('Error al cerrar sesión');
            }
        } catch (error) {
            alert('Error de conexión: ' + error.message);
        }
    });
    </script>
</body>
</html>

