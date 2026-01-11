<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agenda_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan', 150);
            $table->foreignId('jenis_agenda_id')->constrained('jenis_agendas')->restrictOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->string('tempat', 150)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['direncanakan','berjalan','selesai','ditolak'])->default('direncanakan');
            $table->foreignId('surat_masuk_id')->nullable()->constrained('surat_masuks')->restrictOnDelete();
            $table->foreignId('surat_keluar_id')->nullable()->constrained('surat_keluars')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk performa
            $table->index(['jenis_agenda_id', 'waktu_mulai']);
            $table->index(['surat_masuk_id']);
            $table->index(['surat_keluar_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agenda_kegiatans');
    }
};
