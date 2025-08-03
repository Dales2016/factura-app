<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturaController;

Route::get('/factura', [FacturaController::class, 'index']);
Route::post('/factura', [FacturaController::class, 'calcular']);
Route::get('/facturas', [FacturaController::class, 'mostrar']); // <-- para listar facturas

// Ruta principal opcional si quieres redirigir a /factura directamente
Route::get('/', function () {
    return redirect('/factura');
});
