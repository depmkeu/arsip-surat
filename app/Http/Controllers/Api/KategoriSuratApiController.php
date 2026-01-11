<?php

namespace App\Http\Controllers\Api;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratApiController extends BaseApiController
{
    public function index()
    {
        $data = KategoriSurat::orderBy('nama_kategori')->paginate(10);
        return $this->ok($data, 'List kategori surat');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_surats,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        $item = KategoriSurat::create($validated);
        return $this->ok($item, 'Kategori dibuat', 201);
    }

    public function show(KategoriSurat $kategori_surat)
    {
        return $this->ok($kategori_surat, 'Detail kategori');
    }

    public function update(Request $request, KategoriSurat $kategori_surat)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_surats,nama_kategori,' . $kategori_surat->id,
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori_surat->update($validated);
        return $this->ok($kategori_surat->fresh(), 'Kategori diperbarui');
    }

    public function destroy(KategoriSurat $kategori_surat)
    {
        $kategori_surat->delete();
        return $this->ok(null, 'Kategori dihapus');
    }
}
