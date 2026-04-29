<style>
    .navbar .nav-link.active {
        color: #356E8A !important;
        font-weight: 600;
        text-decoration: underline;
        text-decoration-color: #356E8A;
        text-underline-offset: 5px;
        text-decoration-thickness: 2px;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm" style="background-color: #F0F5F9;">
    
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/logomejorado.png') }}" alt="Aura Store" width="150" class="d-inline-block align-text-top me-2">
        </a>

        <!-- Botón responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContenido">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenido del navbar -->
        <div class="collapse navbar-collapse" id="navbarContenido">

            <!-- Links (UL lista sin ordenar, y usamos li para cada item)-->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-3">
                <li class="nav-item">
                    <a class="nav-link {{ url('/') === url()->current() ? 'active' : '' }}" href="{{ url('/') }}">INICIO</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ url('/mundial') === url()->current() ? 'active' : '' }}" href="{{ url('/mundial') }}">CAMISETAS MUNDIAL</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ url('/ligas') === url()->current() ? 'active' : '' }}" href="{{ url('/ligas') }}">LIGAS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ url('/catalogo') === url()->current() ? 'active' : '' }}" href="{{ url('/catalogo') }}">CATALOGO</a>
                </li>
            </ul>

            
            <div class="d-flex align-items-center gap-3 ms-lg-5">

                <!-- Instagram -->
                <a href="https://www.instagram.com/aura.store.ctes/" target="_blank" class="text-dark">
                    <img src="{{ asset('assets/iconos/instagram.svg') }}" alt="Instagram" width="25" height="25" style="margin-bottom: 0.2rem;">
                </a>

                <!-- Carrito -->
                <span class="text-dark">
                    <img src="{{ asset('assets/iconos/cart.svg') }}" alt="Carrito" width="25" height="25" style="margin-bottom: 0.2rem;">
                </span>

            </div>
        </div>
    </div>
</nav>