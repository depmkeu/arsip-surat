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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_masuk_id')->constrained('surat_masuks')->restrictOnDelete();
            $table->foreignId('dari_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('ke_user_id')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal');
            $table->enum('status', ['baru','dibaca','diproses','selesai','ditolak'])->default('baru');
            $table->timestamps();

            // Index untuk performa
            $table->index(['surat_masuk_id', 'tanggal']);
            $table->index(['ke_user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
