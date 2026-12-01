<?php

use App\Http\Controllers\VerifikasiWhatsAppController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/verifikasi-wa', [VerifikasiWhatsAppController::class, 'verifyWaView']);
