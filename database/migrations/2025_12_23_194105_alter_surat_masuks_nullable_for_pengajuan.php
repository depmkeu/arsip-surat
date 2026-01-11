<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {
            // dibuat nullable karena untuk mahasiswa ini diisi setelah verifikasi staff/admin
            $table->string('nomor_agenda', 50)->nullable()->change();
            $table->string('nomor_surat_asal', 150)->nullable()->change();
            $table->date('tanggal_surat')->nullable()->change();
            $table->date('tanggal_diterima')->nullable()->change();
            $table->string('asal_surat', 150)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {
            $table->string('nomor_agenda', 50)->nullable(false)->change();
            $table->string('nomor_surat_asal', 150)->nullable(false)->change();
            $table->date('tanggal_surat')->nullable(false)->change();
            $table->date('tanggal_diterima')->nullable(false)->change();
            $table->string('asal_surat', 150)->nullable(false)->change();
        });
    }
};
