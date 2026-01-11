<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgendaKegiatan;
use Illuminate\Http\Request;

class AgendaKegiatanApiController extends Controller
{
    public function index()
    {
        $data = AgendaKegiatan::with(['jenisAgenda','suratMasuk','suratKeluar','pembuat'])
            ->orderByDesc('waktu_mulai')
            ->paginate(10);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan'   => ['required','string','max:150'],
            'jenis_agenda_id' => ['required','exists:jenis_agendas,id'],
            'waktu_mulai'     => ['required','date'],
            'waktu_selesai'   => ['nullable','date','after_or_equal:waktu_mulai'],
            'tempat'          => ['nullable','string','max:150'],
            'keterangan'      => ['nullable','string'],
            'status'          => ['required','in:direncanakan,berjalan,selesai,ditolak'],
            'surat_masuk_id'  => ['nullable','exists:surat_masuks,id'],
            'surat_keluar_id' => ['nullable','exists:surat_keluars,id'],
        ]);

        // rule: tidak boleh dua-duanya terisi
        if (!empty($validated['surat_masuk_id']) && !empty($validated['surat_keluar_id'])) {
            return response()->json([
                'message' => 'Pilih salah satu: surat_masuk_id atau surat_keluar_id (tidak boleh keduanya).'
            ], 422);
        }

        $validated['created_by'] = $request->user()->id;

        $item = AgendaKegiatan::create($validated);

        return response()->json([
            'message' => 'Agenda dibuat',
            'data'    => $item->load(['jenisAgenda','suratMasuk','suratKeluar','pembuat']),
        ], 201);
    }

    public function show(AgendaKegiatan $agenda_kegiatan)
    {
        return response()->json(
            $agenda_kegiatan->load(['jenisAgenda','suratMasuk','suratKeluar','pembuat'])
        );
    }

    public function update(Request $request, AgendaKegiatan $agenda_kegiatan)
    {
        $validated = $request->validate([
            'nama_kegiatan'   => ['required','string','max:150'],
            'jenis_agenda_id' => ['required','exists:jenis_agendas,id'],
            'waktu_mulai'     => ['required','date'],
            'waktu_selesai'   => ['nullable','date','after_or_equal:waktu_mulai'],
            'tempat'          => ['nullable','string','max:150'],
            'keterangan'      => ['nullable','string'],
            'status'          => ['required','in:direncanakan,berjalan,selesai,ditolak'],
            'surat_masuk_id'  => ['nullable','exists:surat_masuks,id'],
            'surat_keluar_id' => ['nullable','exists:surat_keluars,id'],
        ]);

        if (!empty($validated['surat_masuk_id']) && !empty($validated['surat_keluar_id'])) {
            return response()->json([
                'message' => 'Pilih salah satu: surat_masuk_id atau surat_keluar_id (tidak boleh keduanya).'
            ], 422);
        }

        $agenda_kegiatan->update($validated);

        return response()->json([
            'message' => 'Agenda diperbarui',
            'data'    => $agenda_kegiatan->fresh()->load(['jenisAgenda','suratMasuk','suratKeluar','pembuat']),
        ]);
    }

    public function destroy(AgendaKegiatan $agenda_kegiatan)
    {
        $agenda_kegiatan->delete();
        return response()->json(['message' => 'Agenda dihapus']);
    }
}
