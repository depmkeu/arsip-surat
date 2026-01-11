<?php

namespace App\Http\Controllers;

use App\Models\JenisAgenda;
use Illuminate\Http\Request;

class JenisAgendaController extends Controller
{
    public function index()
    {
        $data = JenisAgenda::orderBy('nama_jenis')->paginate(10);
        return view('jenis_agendas.index', compact('data'));
    }

    public function create()
    {
        return view('jenis_agendas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100|unique:jenis_agendas,nama_jenis',
            'deskripsi'  => 'nullable|string',
        ]);

        JenisAgenda::create($validated);

        return redirect()->route('jenis-agendas.index')->with('success', 'Jenis agenda ditambahkan.');
    }

    public function show(JenisAgenda $jenis_agenda)
    {
        return view('jenis_agendas.show', compact('jenis_agenda'));
    }

    public function edit(JenisAgenda $jenis_agenda)
    {
        return view('jenis_agendas.edit', compact('jenis_agenda'));
    }

    public function update(Request $request, JenisAgenda $jenis_agenda)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:100|unique:jenis_agendas,nama_jenis,' . $jenis_agenda->id,
            'deskripsi'  => 'nullable|string',
        ]);

        $jenis_agenda->update($validated);

        return redirect()->route('jenis-agendas.index')->with('success', 'Jenis agenda diperbarui.');
    }

    public function destroy(JenisAgenda $jenis_agenda)
    {
        $jenis_agenda->delete();
        return redirect()->route('jenis-agendas.index')->with('success', 'Jenis agenda dihapus.');
    }
}
