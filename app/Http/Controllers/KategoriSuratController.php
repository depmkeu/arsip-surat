<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    // ambil data dari tabel kategori_surats, urutkan berdasarkan nama_kategori, tampilkan 10 data per halaman, kirim ke view
    public function index()
    {
        $data = KategoriSurat::orderBy('nama_kategori')->paginate(10);
        return view('kategori_surats.index', compact('data'));
    }

    public function create()
    {
        return view('kategori_surats.create');
    }

    public function store(Request $request)
    {
        // validasi
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_surats,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        // simpan ke database
        KategoriSurat::create($validated);

        return redirect()->route('kategori-surats.index')->with('success', 'Kategori surat ditambahkan.');
    }

    // menampilkan detail 1 kategori surat
    public function show(KategoriSurat $kategori_surat)
    {
        return view('kategori_surats.show', compact('kategori_surat'));
    }

    public function edit(KategoriSurat $kategori_surat)
    {
        return view('kategori_surats.edit', compact('kategori_surat'));
    }

    public function update(Request $request, KategoriSurat $kategori_surat)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_surats,nama_kategori,' . $kategori_surat->id, //tidak boleh sama dengan kategori lain tapi boleh sama dengan data ini sendiri
            'deskripsi'     => 'nullable|string',
        ]);

        // update ke database
        $kategori_surat->update($validated);

        return redirect()->route('kategori-surats.index')->with('success', 'Kategori surat diperbarui.');
    }

    public function destroy(KategoriSurat $kategori_surat)
    {
        $kategori_surat->delete();
        return redirect()->route('kategori-surats.index')->with('success', 'Kategori surat dihapus.');
    }
}
