<?php

namespace App\Http\Controllers\Api;

use App\Models\Disposisi;
use Illuminate\Http\Request;

class DisposisiApiController extends BaseApiController
{
    public function index()
    {
        $data = Disposisi::with(['suratMasuk','dariUser','keUser'])
            ->orderByDesc('tanggal')
            ->paginate(10);

        return $this->ok($data, 'List disposisi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'surat_masuk_id' => 'required|exists:surat_masuks,id',
            'dari_user_id'   => 'required|exists:users,id',
            'ke_user_id'     => 'required|exists:users,id|different:dari_user_id',
            'catatan'        => 'nullable|string',
            'tanggal'        => 'nullable|date',
            'status'         => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',
        ]);

        $validated['tanggal'] = $validated['tanggal'] ?? now();

        $item = Disposisi::create($validated);

        return $this->ok(
            $item->load(['suratMasuk','dariUser','keUser']),
            'Disposisi dibuat',
            201
        );
    }

    public function show(Disposisi $disposisi)
    {
        $disposisi->load(['suratMasuk','dariUser','keUser']);
        return $this->ok($disposisi, 'Detail disposisi');
    }

    public function update(Request $request, Disposisi $disposisi)
    {
        $validated = $request->validate([
            'surat_masuk_id' => 'required|exists:surat_masuks,id',
            'dari_user_id'   => 'required|exists:users,id',
            'ke_user_id'     => 'required|exists:users,id|different:dari_user_id',
            'catatan'        => 'nullable|string',
            'tanggal'        => 'nullable|date',
            'status'         => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',
        ]);

        $validated['tanggal'] = $validated['tanggal'] ?? $disposisi->tanggal ?? now();

        $disposisi->update($validated);

        return $this->ok(
            $disposisi->fresh()->load(['suratMasuk','dariUser','keUser']),
            'Disposisi diperbarui'
        );
    }

    public function destroy(Disposisi $disposisi)
    {
        $disposisi->delete();
        return $this->ok(null, 'Disposisi dihapus');
    }
}
