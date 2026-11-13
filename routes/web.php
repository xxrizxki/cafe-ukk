<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('bahan', BahanController::class)->only([
    'index',
    'create',
    'store',
    'edit',
    'update',
    'destroy',
]);