
<footer style="background-color: #356E8A;" class="shadow-sm mt-5 pt-4 ">

    <!-- Sección imagen con línea -->
    <div class="position-relative d-flex align-items-center justify-content-center mb-5" style="height: 100px;">
        <!-- Línea blanca -->
        <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background-color: white;"></div>
        <!-- Imagen encima de la línea -->
        <img src="{{ asset('Assets/logobyn.png') }}" width="80" class="position-relative" style="z-index: 1;">
    </div>
    
    <div class="container">
        <div class="row g-0" style="min-height: 120px;">

            <div class="col-auto" style="padding-right: 10rem;">
                <a href="{{ url('/quienes-somos') }}" class="text-white text-decoration-none d-block mb-2 {{ url('/quienes-somos') === url()->current() ? 'fw-bold text-decoration-underline' : '' }}">QUIENES SOMOS</a>
                <a href="{{ url('/comercializacion') }}" class="text-white text-decoration-none d-block {{ url('/comercializacion') === url()->current() ? 'fw-bold text-decoration-underline' : '' }}">COMERCIALIZACIÓN</a>
            </div>

            <div class="col-auto" style="padding-right: 10rem;">
                <a href="{{ url('/contacto') }}" class="text-white text-decoration-none d-block mb-2 {{ url('/contacto') === url()->current() ? 'fw-bold text-decoration-underline' : '' }}">CONTACTO</a>
                <a href="{{ url('/consultas') }}" class="text-white text-decoration-none d-block {{ url('/consultas') === url()->current() ? 'fw-bold text-decoration-underline' : '' }}">CONSULTAS</a>
            </div>

            <div class="col-auto" style="padding-right: 10rem;">
                <a href="{{ url('/terminos-y-usos') }}" class="text-white text-decoration-none d-block {{ url('/terminos-y-usos') === url()->current() ? 'fw-bold text-decoration-underline' : '' }}">TÉRMINOS Y USOS</a>
            </div>

            <!-- Imágenes derecha dios mio q dolor de cabeza aliniar cosas, rem para aumentar mas el espacio-->
            <div class="col-auto ms-auto d-flex" style="gap: 5rem;">
                <img src="{{ asset('assets/datafiscal.jpg') }}" height="100" style="object-fit: contain;">
                <img src="{{ asset('assets/xbet.png') }}" height="60" style="object-fit: contain;">
            </div>
        </div>
    </div>
    <!-- Barra inferior -->
    <div style="background-color: #F0F5F9;" class="mt-4 py-2">
        <div class="container">
            <small class="text-muted">© 2025 Aura Store. Todos los derechos reservados.</small>
        </div>
    </div>
</footer>