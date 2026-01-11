<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Request khusus untuk MENYIMPAN (CREATE) Agenda Kegiatan
*/
class StoreAgendaKegiatanRequest extends FormRequest
{
    /**
     * Menentukan apakah user boleh melakukan request ini
     * 
     * return true → semua user yang sampai ke route ini diizinkan
     * (pembatasan role sudah di middleware)
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi data saat CREATE agenda
     */
    public function rules(): array
    {
        return [
            // Nama agenda wajib diisi
            'nama_kegiatan'   => ['required', 'string', 'max:150'],

            // Jenis agenda harus ada di tabel jenis_agendas
            'jenis_agenda_id' => ['required', 'integer', 'exists:jenis_agendas,id'],

            // Waktu mulai wajib
            'waktu_mulai'     => ['required', 'date'],

            // Waktu selesai opsional, tapi tidak boleh sebelum waktu mulai
            'waktu_selesai'   => ['nullable', 'date', 'after_or_equal:waktu_mulai'],

            // Informasi tambahan
            'tempat'          => ['nullable', 'string', 'max:150'],
            'keterangan'      => ['nullable', 'string'],

            // Status agenda (workflow sederhana)
            'status'          => ['nullable', 'in:direncanakan,berjalan,selesai,ditolak'],

            // Relasi opsional ke surat masuk ATAU surat keluar
            'surat_masuk_id'  => ['nullable', 'integer', 'exists:surat_masuks,id'],
            'surat_keluar_id' => ['nullable', 'integer', 'exists:surat_keluars,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {

            // Cek apakah surat masuk diisi
            $masuk  = $this->filled('surat_masuk_id');

            // Cek apakah surat keluar diisi
            $keluar = $this->filled('surat_keluar_id');

            /**
             * Aturan bisnis:
             * Agenda hanya boleh terkait ke SATU jenis surat
             * - Surat Masuk ATAU
             * - Surat Keluar
             * Tidak boleh dua-duanya
             */
            if ($masuk && $keluar) {
                $validator->errors()->add(
                    'surat_masuk_id',
                    'Pilih salah satu: surat masuk atau surat keluar (tidak boleh keduanya).'
                );

                $validator->errors()->add(
                    'surat_keluar_id',
                    'Pilih salah satu: surat masuk atau surat keluar (tidak boleh keduanya).'
                );
            }
        });
    }
}
