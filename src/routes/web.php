<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/acercade', function () {
    return "<h1>Hola mundo desde acercade</h1>";
});
Route::get('/saludo', function () {
    $datos = ["nombre" => "Juan", "apellido" => "Perez"];
   // dd($datos);
    return view('presentacion/saludo', $datos);
});
Route::get('/alumnos', function () {
    $alumnos = ["Ana", "Luis", "Carlos", "Marta"];
    return view('presentacion/alumnos', ["listaAlumnos" => $alumnos]);
})->name('ruta.alumnos');

Route::get('/basico', [App\Http\Controllers\Basico::class, 'index']);
Route::get('/basico/{id}', [App\Http\Controllers\Basico::class, 'prueba']);

Route::get('/comun', [App\Http\Controllers\Comun::class, 'index']);
Route::get('/comun/{id}', [App\Http\Controllers\Comun::class, 'saludo']);
Route::resource('tareas', App\Http\Controllers\tareas_controles::class);
