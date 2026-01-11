<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class JenisAgendaSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('jenis_agendas')->upsert(
            [
                [
                    'nama_jenis' => 'Rapat',
                    'deskripsi' => 'Agenda rapat internal/eksternal',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_jenis' => 'Kunjungan',
                    'deskripsi' => 'Agenda kunjungan dinas/instansi',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama_jenis' => 'Kegiatan',
                    'deskripsi' => 'Agenda kegiatan umum',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['nama_jenis'], // unique key
            ['deskripsi', 'updated_at'] // yang diupdate kalau sudah ada
        );
    }
}
