<?php

use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ComputadoraController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('computadoras.index');
});

Route::resource('proveedores', ProveedorController::class)->parameters([
    'proveedores' => 'proveedor'
]);

Route::resource('computadoras', ComputadoraController::class);
Route::get('/computadoras/search', [ComputadoraController::class, 'search'])->name('computadoras.search');