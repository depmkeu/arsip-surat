<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {
            // kolom tambahan untuk pengajuan mahasiswa
            if (!Schema::hasColumn('surat_masuks', 'tujuan_surat')) {
                $table->string('tujuan_surat', 200)->nullable()->after('perihal');
            }

            if (!Schema::hasColumn('surat_masuks', 'tanggal_dibutuhkan')) {
                $table->date('tanggal_dibutuhkan')->nullable()->after('tanggal_diterima');
            }
        });

        /**
         * Best practice pengajuan:
         * Mahasiswa tidak perlu isi nomor agenda / nomor surat asal / tanggal surat / asal surat.
         * Jadi kolom ini sebaiknya nullable.
         *
         * NOTE:
         * change() butuh doctrine/dbal.
         */
        Schema::table('surat_masuks', function (Blueprint $table) {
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
            if (Schema::hasColumn('surat_masuks', 'tujuan_surat')) {
                $table->dropColumn('tujuan_surat');
            }
            if (Schema::hasColumn('surat_masuks', 'tanggal_dibutuhkan')) {
                $table->dropColumn('tanggal_dibutuhkan');
            }
        });

        // Balikin nullable -> NOT NULL (optional, seringnya ga perlu di down)
        Schema::table('surat_masuks', function (Blueprint $table) {
            $table->string('nomor_agenda', 50)->nullable(false)->change();
            $table->string('nomor_surat_asal', 150)->nullable(false)->change();
            $table->date('tanggal_surat')->nullable(false)->change();
            $table->date('tanggal_diterima')->nullable(false)->change();
            $table->string('asal_surat', 150)->nullable(false)->change();
        });
    }
};
