<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LampiranController extends Controller
{
    /**
     * Upload lampiran untuk SURAT MASUK
     * URL: POST /surat-masuks/{surat_masuk}/lampirans
     */
    public function storeForSuratMasuk(Request $request, SuratMasuk $surat_masuk)
    {
        // Validasi file:
        // - wajib ada
        // - harus file
        // - maksimal 5MB (5120 KB)
        $request->validate([
            'file' => ['required','file','max:5120'],
        ]);

        // Ambil file dari request
        $file = $request->file('file');

        // Simpan file ke storage/app/public/lampirans
        // $path berisi lokasi file yang tersimpan
        $path = $file->store('lampirans', 'public');

        // Simpan data lampiran ke database
        // relasi: SuratMasuk -> hasMany Lampiran (polymorphic)
        $surat_masuk->lampirans()->create([
            'path_file' => $path,                         // lokasi file di storage
            'nama_asli' => $file->getClientOriginalName(),// nama file asli
            'mime'      => $file->getClientMimeType(),    // tipe file (pdf, jpg, dll)
            'ukuran'    => $file->getSize(),              // ukuran file (byte)
        ]);

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Lampiran berhasil diupload.');
    }

    /**
     * Upload lampiran untuk SURAT KELUAR
     * URL: POST /surat-keluars/{surat_keluar}/lampirans
     */
    public function storeForSuratKeluar(Request $request, SuratKeluar $surat_keluar)
    {
        // Validasi file upload
        $request->validate([
            'file' => ['required','file','max:5120'],
        ]);

        // Ambil file dari form
        $file = $request->file('file');

        // Simpan file ke folder public/lampirans
        $path = $file->store('lampirans', 'public');

        // Simpan metadata file ke tabel lampirans
        $surat_keluar->lampirans()->create([
            'path_file' => $path,
            'nama_asli' => $file->getClientOriginalName(),
            'mime'      => $file->getClientMimeType(),
            'ukuran'    => $file->getSize(),
        ]);

        // Redirect kembali dengan notifikasi
        return back()->with('success', 'Lampiran berhasil diupload.');
    }

    /**
     * Menghapus lampiran
     * URL: DELETE /lampirans/{lampiran}
     */
    public function destroy(Lampiran $lampiran)
    {
        // Jika file fisik ada di storage, hapus dulu
        if ($lampiran->path_file && Storage::disk('public')->exists($lampiran->path_file)) {
            Storage::disk('public')->delete($lampiran->path_file);
        }

        // Hapus data lampiran dari database
        $lampiran->delete();

        // Kembali ke halaman sebelumnya
        return back()->with('success', 'Lampiran berhasil dihapus.');
    }
}
