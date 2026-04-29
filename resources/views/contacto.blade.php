@extends('layout')

@section('contenido')
<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-8 p-5 shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                
                <h2 class="fw-bold mb-4 text-center" style="color: #1a4a72;">Contactate con Aura Store</h2>
                <p class="text-center text-muted mb-5">Elegí el canal que te resulte más cómodo, estamos para ayudarte.</p>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-white shadow-sm" style="border-radius: 15px;">
                            <i class="bi bi-instagram fs-1 me-3" style="color: #E1306C;"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">Instagram</h5>
                                <a href="https://instagram.com/aura.store.ctes" target="_blank" class="text-decoration-none text-muted small">@aura.store.ctes</a>
                                <p class="mb-0 x-small text-secondary">Vía mensajes directos.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-white shadow-sm" style="border-radius: 15px;">
                            <i class="bi bi-tiktok fs-1 me-3" style="color: #000000;"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">TikTok</h5>
                                <a href="https://tiktok.com/@aura.store.ctes" target="_blank" class="text-decoration-none text-muted small">@aura.store.ctes</a>
                                <p class="mb-0 x-small text-secondary">Vía mensajes directos.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-white shadow-sm" style="border-radius: 15px;">
                            <i class="bi bi-whatsapp fs-1 me-3" style="color: #25d366;"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">WhatsApp</h5>
                                <a href="https://wa.me/543777541134" target="_blank" class="text-decoration-none text-muted small">3777541134</a>
                                <p class="mb-0 x-small text-secondary">Atención personalizada.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-white shadow-sm" style="border-radius: 15px;">
                            <i class="bi bi-envelope-at fs-1 me-3" style="color: #1a4a72;"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">E-mail</h5>
                                <a href="mailto:camisetasAuraStore@gmail.com" class="text-decoration-none text-muted small">Enviar Correo</a>
                                <p class="mb-0 x-small text-secondary">Usar asunto <strong>"Consulta"</strong> o motivo específico.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection