@extends('layout')

@section('contenido')
<div class="container my-4">
    <div class="row g-4">

        <!-- Filtros -->
        <div class="col-12 col-md-3">
            <div style="border-radius: 8px; border: 2px solid #356E8A; padding: 16px;">

                <h6 class="fw-bold mb-3">FILTROS</h6>

                <!-- Categoría -->
                <div class="mb-3">
                    <label class="fw-bold mb-1" style="font-size: 0.85rem;">CATEGORÍA</label>
                    <select class="form-select form-select-sm">
                        <option value="">Todas</option>
                        <option value="mundial">Mundial</option>
                        <option value="ligas">Ligas</option>
                    </select>
                </div>

                <!-- Talle -->
                <div class="mb-3">
                    <label class="fw-bold mb-1" style="font-size: 0.85rem;">TALLE</label>
                    <select class="form-select form-select-sm">
                        <option value="">Todos</option>
                        <option value="s">S</option>
                        <option value="m">M</option>
                        <option value="l">L</option>
                        <option value="xl">XL</option>
                        <option value="xxl">XXL</option>
                    </select>
                </div>

                <!-- Rango de precios -->
                <div class="mb-3">
                    <label class="fw-bold mb-1" style="font-size: 0.85rem;">PRECIO</label>
                    <div class="d-flex justify-content-between mb-1">
                        <small id="precio-min">$0</small>
                        <small id="precio-max">$100.000</small>
                    </div>
                    <input type="range" class="form-range" min="0" max="100000" step="1000" id="slider-min" value="0">
                    <input type="range" class="form-range" min="0" max="100000" step="1000" id="slider-max" value="100000">
                </div>

                <!-- Botón aplicar -->
                <button class="btn btn-sm w-100" style="background-color: #356E8A; color: white; pointer-events: none;">APLICAR</button>

            </div>
        </div>

        <!-- Camisetas -->
        <div class="col-12 col-md-9">
            <div class="row g-3">

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/argentina.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Argentina</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$12000</p>

                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/argentinafan.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Argentina Fan</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$8000</p>
                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/Arsenaltitular.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Arsenal Titular</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$15000</p>
                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/tottenham.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Tottenham</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$12000</p>
                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/roma.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Roma</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$10000</p>
                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div style="height: 420px; border-radius: 8px; border: 2px solid #356E8A; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 8px; overflow: hidden;">
                        <img src="{{ asset('assets/camisetas/bocatitular.jpeg') }}" style="height: 300px; max-width: 100%; object-fit: contain;">
                        <p class="fw-bold mb-0 mt-2 text-center" style="font-size: 0.85rem;">Boca Titular</p>
                        <p class="mb-0 text-center" style="font-size: 0.85rem;">$11000</p>
                        <div class="d-flex gap-2 mt-2" style="margin-top: auto;">
                            <span class="btn btn-sm" style="background-color: #356E8A; color: white; pointer-events: none;">Añadir al carrito</span>
                            <span class="btn btn-sm" style="background-color: white; border: 1px solid #356E8A; color: #356E8A; pointer-events: none;">Ver más</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    const sliderMin = document.getElementById('slider-min');
    const sliderMax = document.getElementById('slider-max');
    const precioMin = document.getElementById('precio-min');
    const precioMax = document.getElementById('precio-max');

    function formatearPrecio(valor) {
        return '$' + Number(valor).toLocaleString('es-AR');
    }

    sliderMin.addEventListener('input', () => {
        if (parseInt(sliderMin.value) > parseInt(sliderMax.value)) {
            sliderMin.value = sliderMax.value;
        }
        precioMin.textContent = formatearPrecio(sliderMin.value);
    });

    sliderMax.addEventListener('input', () => {
        if (parseInt(sliderMax.value) < parseInt(sliderMin.value)) {
            sliderMax.value = sliderMin.value;
        }
        precioMax.textContent = formatearPrecio(sliderMax.value);
    });
</script>
@endsection