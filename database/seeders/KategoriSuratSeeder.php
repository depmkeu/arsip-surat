<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class KategoriSuratSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('kategori_surats')->upsert(
            [
                [
                    'nama_kategori' => 'Umum',
                    'deskripsi' => 'Surat umum',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_kategori' => 'Keuangan',
                    'deskripsi' => 'Surat terkait keuangan',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_kategori' => 'Kepegawaian',
                    'deskripsi' => 'Surat terkait SDM',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['nama_kategori'], // unique key
            ['deskripsi', 'updated_at']
        );
    }
}
