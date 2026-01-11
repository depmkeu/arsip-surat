<?php

namespace App\Http\Controllers\Api;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class SuratMasukApiController extends BaseApiController
{
    public function index()
    {
        $data = SuratMasuk::with(['kategori','pembuat'])
            ->orderByDesc('tanggal_diterima')
            ->paginate(10);

        return $this->ok($data, 'List surat masuk');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_agenda'      => 'required|string|max:50',
            'nomor_surat_asal'  => 'required|string|max:150',
            'tanggal_surat'     => 'required|date',
            'tanggal_diterima'  => 'required|date',
            'asal_surat'        => 'required|string|max:150',
            'perihal'           => 'required|string|max:200',
            'kategori_id'       => 'required|exists:kategori_surats,id',
            'isi_ringkas'       => 'nullable|string',
            'status_disposisi'  => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',
        ]);

        $validated['created_by'] = $request->user()->id ?? 1;

        $item = SuratMasuk::create($validated);

        return $this->ok(
            $item->load(['kategori','pembuat']),
            'Surat masuk dibuat',
            201
        );
    }

    public function show(SuratMasuk $surat_masuk)
    {
        $surat_masuk->load(['kategori','pembuat','disposisis.dariUser','disposisis.keUser','lampirans']);
        return $this->ok($surat_masuk, 'Detail surat masuk');
    }

    public function update(Request $request, SuratMasuk $surat_masuk)
    {
        $validated = $request->validate([
            'nomor_agenda'      => 'required|string|max:50',
            'nomor_surat_asal'  => 'required|string|max:150',
            'tanggal_surat'     => 'required|date',
            'tanggal_diterima'  => 'required|date',
            'asal_surat'        => 'required|string|max:150',
            'perihal'           => 'required|string|max:200',
            'kategori_id'       => 'required|exists:kategori_surats,id',
            'isi_ringkas'       => 'nullable|string',
            'status_disposisi'  => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',
        ]);

        $surat_masuk->update($validated);

        return $this->ok(
            $surat_masuk->fresh()->load(['kategori','pembuat']),
            'Surat masuk diperbarui'
        );
    }

    public function destroy(SuratMasuk $surat_masuk)
    {
        $surat_masuk->delete();
        return $this->ok(null, 'Surat masuk dihapus');
    }

    public function timeline(SuratMasuk $surat_masuk)
{
    $surat_masuk->load([
        'kategori',
        'pembuat',
        'disposisis' => fn($q) => $q->orderByDesc('tanggal'),
        'disposisis.dariUser',
        'disposisis.keUser',
        'lampirans',
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Timeline surat masuk',
        'data' => [
            'surat' => [
                'id' => $surat_masuk->id,
                'nomor_agenda' => $surat_masuk->nomor_agenda,
                'nomor_surat_asal' => $surat_masuk->nomor_surat_asal,
                'tanggal_surat' => optional($surat_masuk->tanggal_surat)->toDateString(),
                'tanggal_diterima' => optional($surat_masuk->tanggal_diterima)->toDateString(),
                'asal_surat' => $surat_masuk->asal_surat,
                'perihal' => $surat_masuk->perihal,
                'kategori' => $surat_masuk->kategori?->nama_kategori,
                'status_disposisi' => $surat_masuk->status_disposisi,
                'created_by' => $surat_masuk->created_by,
            ],
            'timeline' => $surat_masuk->disposisis->map(fn($d) => [
                'id' => $d->id,
                'tanggal' => optional($d->tanggal)->toDateTimeString(),
                'status' => $d->status,
                'dari_user' => $d->dariUser?->name,
                'ke_user' => $d->keUser?->name,
                'catatan' => $d->catatan,
            ]),
            'lampirans' => $surat_masuk->lampirans->map(fn($l) => [
                'id' => $l->id,
                'nama_asli' => $l->nama_asli,
                'mime' => $l->mime,
                'ukuran' => $l->ukuran,
                'path_file' => $l->path_file,
            ]),
        ],
    ]);
}
}