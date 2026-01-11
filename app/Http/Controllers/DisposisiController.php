<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    public function index()
    {
        $data = Disposisi::with(['suratMasuk','dariUser','keUser'])
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('disposisis.index', compact('data'));
    }

    public function create()
    {
        $suratMasuks = SuratMasuk::orderByDesc('tanggal_diterima')->get();
        $users = User::orderBy('name')->get();

        return view('disposisis.create', compact('suratMasuks','users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'surat_masuk_id' => ['required','exists:surat_masuks,id'],
        'ke_user_id'     => ['required','exists:users,id','different:'.auth()->id()],
        'catatan'        => ['nullable','string'],
        'tanggal'        => ['nullable','date'],
        'status'         => ['nullable','in:baru,dibaca,diproses,selesai,ditolak'],
    ]);

        $validated['dari_user_id'] = auth()->id();
        $validated['tanggal'] = $validated['tanggal'] ?? now();

        Disposisi::create($validated);

        return redirect()->route('disposisis.index')->with('success', 'Disposisi ditambahkan.');
    }

    public function show(Disposisi $disposisi)
    {
        $disposisi->load(['suratMasuk','dariUser','keUser']);
        return view('disposisis.show', compact('disposisi'));
    }

    public function edit(Disposisi $disposisi)
    {
        $suratMasuks = SuratMasuk::orderByDesc('tanggal_diterima')->get();
        $users = User::orderBy('name')->get();

        return view('disposisis.edit', compact('disposisi','suratMasuks','users'));
    }

    public function update(Request $request, Disposisi $disposisi)
    {
        $validated = $request->validate([
            'surat_masuk_id' => ['required','exists:surat_masuks,id'],
            'dari_user_id'   => ['required','exists:users,id'],
            'ke_user_id'     => ['required','exists:users,id','different:dari_user_id'],
            'catatan'        => ['nullable','string'],
            'tanggal'        => ['nullable','date'],
            'status'         => ['nullable','in:baru,dibaca,diproses,selesai,ditolak'],
        ]);

        $validated['tanggal'] = $validated['tanggal'] ?? $disposisi->tanggal ?? now();

        $disposisi->update($validated);

        return redirect()->route('disposisis.show', $disposisi)->with('success', 'Disposisi diperbarui.');
    }

    public function destroy(Disposisi $disposisi)
    {
        $disposisi->delete();
        return redirect()->route('disposisis.index')->with('success', 'Disposisi dihapus.');
    }
}
