<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PublicController;
use App\Livewire\PendaftaranUsaha;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/pendaftaran', PendaftaranUsaha::class)->name('pendaftaran');
Route::view('/peta-sebaran', 'peta')->name('peta');
Route::middleware(['auth'])->group(function () {
    Route::get('/dokumen/sertifikat-ukm/{sme}', [DocumentController::class, 'cetakSertifikatSme'])->name('pdf.sertifikat.sme');
});
