<?php

use App\Http\Controllers\JugueteController;
use App\Http\Controllers\PagoStripeController;
use App\Http\Controllers\VentaController;
use App\Models\PagoStripe;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main.main');
});


Route::apiResource('/juguetes', JugueteController::class);
Route::apiResource('/ventas', VentaController::class);
Route::apiResource('/pagos', PagoStripeController::class);