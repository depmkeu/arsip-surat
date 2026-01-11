<?php

namespace App\Http\Controllers\Api;

use App\Models\JenisAgenda;
use Illuminate\Http\Request;

class JenisAgendaApiController extends BaseApiController
{
    public function index()
    {
        $data = JenisAgenda::orderBy('nama_jenis')->paginate(10);
        return $this->ok($data, 'List jenis agenda');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100|unique:jenis_agendas,nama_jenis',
            'deskripsi'  => 'nullable|string',
        ]);

        $item = JenisAgenda::create($validated);
        return $this->ok($item, 'Jenis agenda dibuat', 201);
    }

    public function show(JenisAgenda $jenis_agenda)
    {
        return $this->ok($jenis_agenda, 'Detail jenis agenda');
    }

    public function update(Request $request, JenisAgenda $jenis_agenda)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100|unique:jenis_agendas,nama_jenis,' . $jenis_agenda->id,
            'deskripsi'  => 'nullable|string',
        ]);

        $jenis_agenda->update($validated);
        return $this->ok($jenis_agenda->fresh(), 'Jenis agenda diperbarui');
    }

    public function destroy(JenisAgenda $jenis_agenda)
    {
        $jenis_agenda->delete();
        return $this->ok(null, 'Jenis agenda dihapus');
    }
}
