<?php

namespace App\Http\Controllers\Api;

use App\Models\Lampiran;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LampiranApiController extends BaseApiController
{
    public function storeForSuratMasuk(Request $request, SuratMasuk $surat_masuk)
    {
        $request->validate([
            'file' => ['required','file','max:5120','mimes:pdf,jpg,jpeg,png']
        ]);

        $file = $request->file('file');
        $path = $file->store('lampirans', 'public');

        $lampiran = $surat_masuk->lampirans()->create([
            'path_file' => $path,
            'nama_asli' => $file->getClientOriginalName(),
            'mime'      => $file->getClientMimeType(),
            'ukuran'    => $file->getSize(),
        ]);

        return $this->ok($lampiran, 'Lampiran diupload', 201);
    }

    public function storeForSuratKeluar(Request $request, SuratKeluar $surat_keluar)
    {
        $request->validate([
            'file' => ['required','file','max:5120','mimes:pdf,jpg,jpeg,png']
        ]);

        $file = $request->file('file');
        $path = $file->store('lampirans', 'public');

        $lampiran = $surat_keluar->lampirans()->create([
            'path_file' => $path,
            'nama_asli' => $file->getClientOriginalName(),
            'mime'      => $file->getClientMimeType(),
            'ukuran'    => $file->getSize(),
        ]);

        return $this->ok($lampiran, 'Lampiran diupload', 201);
    }

    public function destroy(Lampiran $lampiran)
    {
        if ($lampiran->path_file && Storage::disk('public')->exists($lampiran->path_file)) {
            Storage::disk('public')->delete($lampiran->path_file);
        }

        $lampiran->delete();

        return $this->ok(null, 'Lampiran dihapus');
    }
}
