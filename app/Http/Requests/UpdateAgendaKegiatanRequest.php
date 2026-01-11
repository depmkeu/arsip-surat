<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAgendaKegiatanRequest extends FormRequest
{
    /**
     * Semua user yang lolos middleware diizinkan
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi saat UPDATE
     * 
     * "sometimes" artinya:
     * - Kalau field dikirim → divalidasi
     * - Kalau tidak dikirim → diabaikan
     */
    public function rules(): array
    {
        return [
            'nama_kegiatan'   => ['sometimes', 'required', 'string', 'max:150'],
            'jenis_agenda_id' => ['sometimes', 'required', 'integer', 'exists:jenis_agendas,id'],

            'waktu_mulai'     => ['sometimes', 'required', 'date'],
            'waktu_selesai'   => ['nullable', 'date', 'after_or_equal:waktu_mulai'],

            'tempat'          => ['nullable', 'string', 'max:150'],
            'keterangan'      => ['nullable', 'string'],

            'status'          => ['nullable', 'in:direncanakan,berjalan,selesai,ditolak'],

            'surat_masuk_id'  => ['nullable', 'integer', 'exists:surat_masuks,id'],
            'surat_keluar_id' => ['nullable', 'integer', 'exists:surat_keluars,id'],
        ];
    }

    /**
     * (tidak boleh dua relasi surat sekaligus)
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {

            $masuk  = $this->filled('surat_masuk_id');
            $keluar = $this->filled('surat_keluar_id');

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
