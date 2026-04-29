<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Aura Store</title>

        <link rel="stylesheet" href="{{asset('vendor/bootstrap/css/bootstrap.min.css') }}">
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    </head>
    
    <body style="background-color: #F0F5F9;">
        @include('partes.navbar')

        <main style="min-height: 80vh;">
            @yield('contenido')
        </main>

        @include('partes.footer')
    </body>

    
</html>
