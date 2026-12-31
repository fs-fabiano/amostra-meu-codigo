<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(UsuarioController::class)->group(function () {
    Route::post('/usuario/criar', 'criar')
        ->middleware(app()->isProduction() ? 'throttle:criar-usuario' : []);
});
