@extends('layout')

@section('contenido')
<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 p-4 text-center shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                
                <div class="mb-4">
                    <img src="{{ asset('assets/Profile-Picture.png') }}"
                         alt="Nosotros" 
                         class="img-fluid shadow-sm" 
                         style="border-radius: 20px; max-height: 350px; width: 70%; object-fit: cover;">
                </div>

                <div class="px-3">
                    <h2 class="fw-bold mb-3" style="color: #1a4a72;">¿Quiénes Somos?</h2>
                    <p class="text-secondary fs-5">
                        Somos un equipo apasionado por el fútbol que decidió fundar <strong>Aura Store</strong> en el 2023 para acercar las mejores camisetas importadas al mejor precio pensado para el verdadero hincha. 
                        Desde Corrientes, trabajamos cada día para ofrecer calidad y exclusividad en cada prenda.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection