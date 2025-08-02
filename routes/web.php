<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});













use App\Http\Controllers\FacturaController;

Route::get('/factura', [FacturaController::class, 'index']);
Route::post('/factura', [FacturaController::class, 'calcular']);
