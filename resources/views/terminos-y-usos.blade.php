@extends('layout')

@section('contenido')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-10 p-5 shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                
                <h2 class="fw-bold mb-4 text-center" style="color: #1a4a72;">Términos, Condiciones y Aviso Legal</h2>
                
                <div class="accordion accordion-flush" id="accordionTerms" style="background: transparent;">
                    
                    <div class="accordion-item" style="background: transparent;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#term1" style="background-color: #e3f2fd; color: #1a4a72;">
                                1. Identidad y Servicios
                            </button>
                        </h2>
                        <div id="term1" class="accordion-collapse collapse" data-bs-parent="#accordionTerms">
                            <div class="accordion-body">
                                El sitio web <strong>Aura Store</strong> es operado por Nicolás Goral y Ezequiel Hernandez Diaz bajo la razón social <strong>Aura Store G&H S.H.</strong>. Ofrecemos la venta de indumentaria deportiva de alta calidad, especializada en camisetas de fútbol nacionales e internacionales.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" style="background: transparent;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#term2" style="background-color: #e3f2fd; color: #1a4a72;">
                                2. Formas de Pago y Promociones
                            </button>
                        </h2>
                        <div id="term2" class="accordion-collapse collapse" data-bs-parent="#accordionTerms">
                            <div class="accordion-body">
                                Aceptamos todos los medios de pago. Ofrecemos 1 a 3 cuotas sin interés según la entidad bancaria. El beneficio del 5% de descuento por transferencia es acumulable únicamente con promociones de compras mayoristas (5 unidades o más del mismo equipo).
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" style="background: transparent;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#term3" style="background-color: #e3f2fd; color: #1a4a72;">
                                3. Envíos y Tiempos de Entrega
                            </button>
                        </h2>
                        <div id="term3" class="accordion-collapse collapse" data-bs-parent="#accordionTerms">
                            <div class="accordion-body">
                                Las entregas se realizan vía <strong>Vía Cargo</strong> o <strong>Correo Argentino</strong>. El tiempo estimado de despacho es de 48 a 72 horas hábiles tras la confirmación de la compra vía WhatsApp. Aura Store no se responsabiliza por demoras ajenas derivadas de las empresas de logística mencionadas.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" style="background: transparent;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#term4" style="background-color: #e3f2fd; color: #1a4a72;">
                                4. Garantías y Soporte Postventa
                            </button>
                        </h2>
                        <div id="term4" class="accordion-collapse collapse" data-bs-parent="#accordionTerms">
                            <div class="accordion-body">
                                Todos nuestros productos cuentan con garantía por fallas de fábrica. Los cambios se gestionan dentro de los 7 días de recibido el producto, siempre que la prenda conserve sus etiquetas originales y no presente signos de uso o lavado. El soporte postventa se canaliza exclusivamente por nuestra línea de WhatsApp.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" style="background: transparent;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#term5" style="background-color: #e3f2fd; color: #1a4a72;">
                                5. Políticas de Privacidad
                            </button>
                        </h2>
                        <div id="term5" class="accordion-collapse collapse" data-bs-parent="#accordionTerms">
                            <div class="accordion-body">
                                Los datos suministrados por el cliente (Nombre, DNI, Domicilio) serán utilizados únicamente para fines de facturación y logística, garantizando la confidencialidad de la información y el cumplimiento de las normativas vigentes.
                            </div>
                        </div>
                    </div>

                </div> <div class="mt-4 text-center">
                    <p class="text-muted small">Última actualización: Abril 2026</p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection