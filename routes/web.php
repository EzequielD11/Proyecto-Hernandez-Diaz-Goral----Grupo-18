<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/comercializacion', function () { return view('comercializacion'); });
Route::get('/consultas', function () { return view('consultas'); });
Route::get('/contacto', function () { return view('contacto'); });
Route::get('/quienes-somos', function () { return view('quienes-somos'); });
Route::get('/terminos-y-usos', function () { return view('terminos-y-usos'); });
Route::get('/mundial', function () { return view('mundial'); });
Route::get('/ligas', function () { return view('ligas'); });
Route::get('/catalogo', function () { return view('catalogo'); });
Route::get('/exito', function () { return view('exito'); });

