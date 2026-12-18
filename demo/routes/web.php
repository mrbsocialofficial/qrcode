<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QRController;

Route::get('/', function () {
    return view('index');
});

Route::post('/qr', [QRController::class, 'index'])->name('qr');
Route::get('/qr-image', [QRController::class, 'image'])->name('qr-image');
Route::get('/form', fn () => view('form'))->name('form');
Route::post('/qr-fill', [QRController::class, 'fill'])->name('fill');
