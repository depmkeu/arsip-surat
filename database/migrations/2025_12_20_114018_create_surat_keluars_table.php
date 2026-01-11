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
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_agenda', 50);
            $table->string('nomor_surat', 100)->unique();
            $table->date('tanggal_surat');
            $table->string('tujuan_surat', 150);
            $table->string('perihal', 200);
            $table->enum('status', ['draf','final','terkirim','dibatalkan'])->default('draf');
            $table->foreignId('kategori_id')->constrained('kategori_surats')->restrictOnDelete();
            $table->text('isi_ringkas')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
