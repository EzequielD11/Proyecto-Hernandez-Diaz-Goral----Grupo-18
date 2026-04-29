@extends('layout')

@section('contenido')

<div class="container my-4">
    <div class="position-relative">
        <div class="d-flex gap-2" style="height: 350px;">

            <!-- Imagen principal (más ancha) -->
            <div class="position-relative" style="flex: 2;">
                <img id="img-principal" src="{{ asset('assets/carrusel/argentina.jpeg') }}"
                    class="rounded" style="width:100%; height:100%; object-fit:cover;">
                <div class="position-absolute bottom-0 start-0 p-3">
                    <p id="texto-principal" class="fw-bold fs-4 mb-2" 
                        style="color: white; text-shadow: 2px 2px 0 black;"">
                        ANTICIPA EL <br>MUNDIAL 2026!
                    </p>
                    <span class="btn btn-light" style="pointer-events: none;">Ver Más</span>
                </div>
            </div>

            <!-- Imagen secundaria 1 -->
            <div style="flex: 1;">
                <img id="img-secundaria1" src="{{ asset('assets/carrusel/italia.jpeg') }}"
                    class="rounded" style="width:100%; height:100%; object-fit:cover;">
            </div>

            <!-- Imagen secundaria 2 -->
            <div style="flex: 1;">
                <img id="img-secundaria2" src="{{ asset('assets/carrusel/españa.jpeg') }}"
                    class="rounded" style="width:100%; height:100%; object-fit:cover;">
            </div>

        </div>

        <!-- Flecha izquierda -->
        <button onclick="mover(-1)" class="position-absolute top-50 start-0"
            style="background:none; border:none; z-index:10; transform: translateY(-50%);">
            <img src="{{ asset('assets/iconos/flecha-izquierda.svg') }}" width="40" height="40">
        </button>

        <!-- Flecha derecha -->
        <button onclick="mover(1)" class="position-absolute top-50 end-0"
            style="background:none; border:none; z-index:10; transform: translateY(-50%);">
            <img src="{{ asset('assets/iconos/flecha-derecha.svg') }}" width="40" height="40">
        </button>

        
    </div>
    <div id="indicadores" class="d-flex justify-content-center gap-2 mt-3"></div>
</div>

<div class="container my-4">
    <h5 class="fw-bold mb-3 text-center">SECCION DE LIGAS</h5>
    <div class="row justify-content-center g-3">

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="{{ url('/ligas') }}" class="text-decoration-none">
                <div style="height: 100px; border-radius: 8px; border: 2px solid #356E8A; display: flex; align-items: center; justify-content: center; padding: 8px;">
                    <img src="{{ asset('assets/ligas/afa.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="{{ url('/ligas') }}" class="text-decoration-none">
                <div style="height: 100px; border-radius: 8px; border: 2px solid #356E8A; display: flex; align-items: center; justify-content: center; padding: 8px;">
                    <img src="{{ asset('assets/ligas/laliga.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="{{ url('/ligas') }}" class="text-decoration-none">
                <div style="height: 100px; border-radius: 8px; border: 2px solid #356E8A; display: flex; align-items: center; justify-content: center; padding: 8px;">
                    <img src="{{ asset('assets/ligas/premier.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="{{ url('/ligas') }}" class="text-decoration-none">
                <div style="height: 100px; border-radius: 8px; border: 2px solid #356E8A; display: flex; align-items: center; justify-content: center; padding: 8px;">
                    <img src="{{ asset('assets/ligas/seriea.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
            </a>
        </div>

    </div>
</div>


<div class="row justify-content-center my-5">
    <div class="col-12" style="max-width: 60%; border-top: 3px solid #356E8A; border-bottom: 3px solid #356E8A; padding: 20px 0;">
        <div class="d-flex justify-content-center align-items-center gap-3">
            <a href="{{ url('/comercializacion') }}" style="display: contents;">
                <img src="{{ asset('assets/envios2.png') }}" style="max-height: 250px; max-width: 30%;">
            </a>

            <a href="{{ url('/comercializacion') }}" style="display: contents;">
                <img src="{{ asset('assets/pagos2.png') }}" style="max-height: 250px; max-width: 30%;">
            </a>

            <a href="{{ url('/contacto') }}" style="display: contents;">
                <img src="{{ asset('assets/cambios2.png') }}" style="max-height: 250px; max-width: 30%;">
            </a>
        </div>
    </div>
</div>




<div class="container my-4">
    <h5 class="fw-bold mb-3 text-center">CONTENIDO DESTACADO</h5>
    <div class="row justify-content-center g-3">

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/firmadamessi.png') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta firmada por Lionel Messi</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$2000000.00</p>
            </div>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/argentinafan.jpeg') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta Argentina alternativa</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$00.000</p>
            </div>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/barcelona.jpeg') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta <br>Barcelona</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$00.000</p>
            </div>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/bocatitular.jpeg') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta <br>Boca Juniors</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$00.000</p>
            </div>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/realmadrid.jpeg') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta <br>Real Madrid</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$00.000</p>
            </div>
        </div>

        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div style="min-height: 300px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px;">
                <img src="{{ asset('assets/camisetas/riber.jpeg') }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Camiseta <br>RiBer Plate</p>
                <p class="mb-0 text-center" style="font-size: 0.85rem;">$00.000</p>
            </div>
        </div>

    </div>
</div>


<script>
    const imagenes = [
        { src: "{{ asset('assets/carrusel/argentina.jpeg') }}", titulo: "ANTICIPA EL <br>MUNDIAL 2026!" },
        { src: "{{ asset('assets/carrusel/italia.jpeg') }}", titulo: "ANTICIPA EL <br>MUNDIAL 2026!" },
        { src: "{{ asset('assets/carrusel/españa.jpeg') }}", titulo: "ANTICIPA EL <br>MUNDIAL 2026!" },
        { src: "{{ asset('assets/carrusel/argentinasuplente.jpg') }}", titulo: "ANTICIPA EL <br>MUNDIAL 2026!" },
        { src: "{{ asset('assets/carrusel/portugal.jpg') }}", titulo: "ANTICIPA EL <br>MUNDIAL 2026!" },
    ];

    let actual = 0;

    function inicializarIndicadores() {
        const contenedor = document.getElementById('indicadores');
        imagenes.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.style.cssText = `width:12px; height:12px; border-radius:50%; border:none; padding:0; cursor:pointer; transition: background-color 0.3s; background-color:${i === 0 ? '#356E8A' : '#adb5bd'};`;
            dot.addEventListener('click', () => irA(i));
            contenedor.appendChild(dot);
        });
    }

    function actualizarIndicadores() {
        document.querySelectorAll('#indicadores button').forEach((dot, i) => {
            dot.style.backgroundColor = i === actual ? '#356E8A' : '#adb5bd';
        });
    }

    function irA(indice) {
        actual = indice;
        document.getElementById('img-principal').src = imagenes[actual].src;
        document.getElementById('texto-principal').innerHTML = imagenes[actual].titulo;
        document.getElementById('img-secundaria1').src = imagenes[(actual + 1) % imagenes.length].src;
        document.getElementById('img-secundaria2').src = imagenes[(actual + 2) % imagenes.length].src;
        actualizarIndicadores();
    }

    function mover(direccion) {
        irA((actual + direccion + imagenes.length) % imagenes.length);
    }

    inicializarIndicadores();
</script>
@endsection