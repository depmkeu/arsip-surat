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
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_agenda', 50);
            $table->string('nomor_surat_asal', 150);
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');
            $table->string('asal_surat', 150);
            $table->string('perihal', 200);
            $table->foreignId('kategori_id')->constrained('kategori_surats')->restrictOnDelete();
            $table->text('isi_ringkas')->nullable();
            $table->enum('status_disposisi', ['baru','dibaca','diproses','selesai','ditolak'])->default('baru');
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
        Schema::dropIfExists('surat_masuks');
    }
};
