<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\KategoriSuratApiController;
use App\Http\Controllers\Api\JenisAgendaApiController;
use App\Http\Controllers\Api\SuratMasukApiController;
use App\Http\Controllers\Api\SuratKeluarApiController;
use App\Http\Controllers\Api\AgendaKegiatanApiController;
use App\Http\Controllers\Api\DisposisiApiController;
use App\Http\Controllers\Api\LampiranApiController;

Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');

Route::middleware('auth.apitoken')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');

    Route::apiResource('kategori-surats', KategoriSuratApiController::class);
    Route::apiResource('jenis-agendas', JenisAgendaApiController::class);
    Route::apiResource('surat-masuks', SuratMasukApiController::class);
    Route::apiResource('surat-keluars', SuratKeluarApiController::class);
    Route::apiResource('agenda-kegiatans', AgendaKegiatanApiController::class);
    Route::apiResource('disposisis', DisposisiApiController::class);

    // Lampiran (upload) untuk surat masuk/keluar
    Route::post('surat-masuks/{surat_masuk}/lampirans', [LampiranApiController::class, 'storeForSuratMasuk']);
    Route::post('surat-keluars/{surat_keluar}/lampirans', [LampiranApiController::class, 'storeForSuratKeluar']);
    Route::delete('lampirans/{lampiran}', [LampiranApiController::class, 'destroy']);
});
