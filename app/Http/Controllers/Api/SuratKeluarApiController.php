<?php

namespace App\Http\Controllers\Api;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;

class SuratKeluarApiController extends BaseApiController
{
    public function index()
    {
        $data = SuratKeluar::with(['kategori','pembuat'])
            ->orderByDesc('tanggal_surat')
            ->paginate(10);

        return $this->ok($data, 'List surat keluar');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_agenda'   => 'required|string|max:50',
            'nomor_surat'    => 'required|string|max:100|unique:surat_keluars,nomor_surat',
            'tanggal_surat'  => 'required|date',
            'tujuan_surat'   => 'required|string|max:150',
            'perihal'        => 'required|string|max:200',
            'status'         => 'nullable|in:draf,final,terkirim,dibatalkan',
            'kategori_id'    => 'required|exists:kategori_surats,id',
            'isi_ringkas'    => 'nullable|string',
        ]);

        $validated['created_by'] = $request->user()->id ?? 1;

        $item = SuratKeluar::create($validated);

        return $this->ok(
            $item->load(['kategori','pembuat']),
            'Surat keluar dibuat',
            201
        );
    }

    public function show(SuratKeluar $surat_keluar)
    {
        $surat_keluar->load(['kategori','pembuat','lampirans']);
        return $this->ok($surat_keluar, 'Detail surat keluar');
    }

    public function update(Request $request, SuratKeluar $surat_keluar)
    {
        $validated = $request->validate([
            'nomor_agenda'   => 'required|string|max:50',
            'nomor_surat'    => 'required|string|max:100|unique:surat_keluars,nomor_surat,' . $surat_keluar->id,
            'tanggal_surat'  => 'required|date',
            'tujuan_surat'   => 'required|string|max:150',
            'perihal'        => 'required|string|max:200',
            'status'         => 'nullable|in:draf,final,terkirim,dibatalkan',
            'kategori_id'    => 'required|exists:kategori_surats,id',
            'isi_ringkas'    => 'nullable|string',
        ]);

        $surat_keluar->update($validated);

        return $this->ok(
            $surat_keluar->fresh()->load(['kategori','pembuat']),
            'Surat keluar diperbarui'
        );
    }

    public function destroy(SuratKeluar $surat_keluar)
    {
        $surat_keluar->delete();
        return $this->ok(null, 'Surat keluar dihapus');
    }
}
