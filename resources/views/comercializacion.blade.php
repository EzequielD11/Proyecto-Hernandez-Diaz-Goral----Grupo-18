@extends('layout')

@section('contenido')
<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-8 p-5 shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                
                <h2 class="fw-bold mb-4 text-center" style="color: #1a4a72;">Información Comercial</h2>
                
                <div class="ps-md-4">
                    <ul class="list-unstyled fs-5" style="color: #444; line-height: 2;">
                        <li class="mb-3">
                            <i class="bi bi-truck text-primary me-2"></i>
                            Hacemos envíos a todo el país a través de <strong>Vía Cargo</strong> y <strong>Correo Argentino</strong>.
                        </li>


                        <li class="mb-3">
                            <i class="bi bi-credit-card text-primary me-2"></i>
                            <strong>Medios de pago y Financiación:</strong>
                            <div class="ms-4 mt-2 small text-secondary">
                                <p class="mb-2">
                                    Aceptamos todas las tarjetas de crédito y débito (Visa, Mastercard, Cabal y American Express). 
                                    También podés abonar a través de <strong>Mercado Pago, Modo, Cuenta DNI o Personal Pay</strong> mediante transferencia o escaneo de QR.
                                </p>
                                <p class="mb-2">
                                    Ofrecemos <strong>1 a 3 cuotas sin interés</strong> con todas las tarjetas de crédito bancarizadas.
                                </p>
                                <div class="p-3 mb-2 border border-primary border-opacity-25" style="background-color: rgba(13, 110, 253, 0.05); border-radius: 15px;">
                                    <p class="mb-0 text-primary fw-bold">
                                        <i class="bi bi-star-fill me-1"></i> Beneficio Exclusivo Banco de Corrientes:
                                    </p>
                                    <p class="mb-0 text-dark">
                                        Los días <strong>miércoles y jueves</strong>, aprovechá <strong>3 y 6 cuotas sin interés</strong> con tu tarjeta de crédito del Banco de Corrientes, sumado a un <strong>10% de reintegro</strong> en el total de tu compra.
                                    </p>
                                </div>
                            </div>
                        </li>


                        <li class="mb-3 d-flex">
                            <i class="bi bi-people-fill text-primary me-2 mt-1"></i>
                            <span>Descuentos especiales en pedidos de 5 o más camisetas del mismo equipo con hasta un <strong>15% de descuento</strong>.</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="bi bi-cash-stack text-primary me-2 mt-1"></i>
                            <span><strong>5% de descuento EXTRA</strong> abonando mediante transferencia bancaria.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection