@extends('layout')

@section('contenido')
{{-- Aca simplemente lo hacemos de forma visual, no hay nada de backend, por lo que el formulario no hace nada, solo es para mostrarlo --}}
<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <h1 class="text-center mb-4" style="color: #356E8A; font-weight: 700;">¿Te quedó alguna duda?</h1>
            <div class="col-md-8 p-5 shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Direccion de E-mail</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    <div id="emailHelp" class="form-text">email@example.com</div>
                </div>
                <div class="mb-3">
                    <label for="nombreApellido" class="form-label">Nombre y Apellido</label>
                    <input type="text" class="form-control" id="nombreApellido">
                </div>
                <div class="mb-3">
                    <label for="consulta" class="form-label">Consulta</label>
                    <textarea class="form-control" id="consulta" rows="6" style="min-height: 180px;"></textarea>
                </div>
                <a href="{{ url('/exito') }}" class="btn btn-primary">Enviar</a>
            </div>
        </div>
    </div>
</section>
@endsection

{{-- ESTO ES PARA EL FORMULARIO POSTA
<section class="py-5 d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <h1 class="text-center mb-4" style="color: #356E8A; font-weight: 700;">¿Te quedó alguna duda?</h1>
            <div class="col-md-8 p-5 shadow-sm" style="background-color: #e3f2fd; border-radius: 30px; border: 1px solid #dee2e6;">
                <form>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Direccion de E-mail</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">email@example.com</div>
                    </div>
                    <div class="mb-3">
                        <label for="nombreApellido" class="form-label">Nombre y Apellido</label>
                        <input type="text" class="form-control" id="nombreApellido">
                    </div>
                    <div class="mb-3">
                        <label for="consulta" class="form-label">Consulta</label>
                        <textarea class="form-control" id="consulta" rows="6" style="min-height: 180px;"></textarea>
                    </div>
                    <a class="nav-link {{ url('/exito') }}">
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </a>
                </form>

            </div>
        </div>
    </div>
</section>

--}}