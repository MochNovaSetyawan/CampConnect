<?php

use App\Http\Controllers\SeminarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SeminarController::class, 'index'])->name('home');
Route::get('/seminar/{event}', [SeminarController::class, 'show'])->name('seminars.show');
Route::post('/seminar/{event}/daftar', [SeminarController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('seminars.register');
Route::post('/cek-pendaftaran', [SeminarController::class, 'lookup'])
    ->middleware('throttle:20,1')
    ->name('registrations.lookup');
Route::get('/lupa-kode-pendaftaran', [SeminarController::class, 'recoveryForm'])
    ->name('registrations.recovery');
Route::post('/lupa-kode-pendaftaran', [SeminarController::class, 'recover'])
    ->middleware('throttle:5,1')
    ->name('registrations.recover');
Route::get('/pendaftaran/{participant}', [SeminarController::class, 'registration'])
    ->name('registrations.show');
Route::post('/pendaftaran/{participant}/bukti-pembayaran', [SeminarController::class, 'uploadProof'])
    ->middleware('throttle:10,1')
    ->name('registrations.payment');
