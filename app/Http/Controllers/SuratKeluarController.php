<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    public function __construct()
    {
        // Middleware role
        // Artinya: hanya ADMIN dan STAFF yang boleh akses semua fitur surat keluar
        // Mahasiswa otomatis ditolak
        $this->middleware('role:admin,staff');
    }

    /**
     * Menampilkan daftar surat keluar
     * URL: GET /surat-keluars
     */
    public function index()
    {
        // Ambil surat keluar + relasi kategori & pembuat
        // with() → eager loading biar query efisien
        $data = SuratKeluar::with(['kategori','pembuat'])
            ->orderByDesc('tanggal_surat') // terbaru di atas
            ->paginate(10);                // pagination 10 data

        return view('surat_keluars.index', compact('data'));
    }

    /**
     * Menampilkan form tambah surat keluar
     * URL: GET /surat-keluars/create
     */
    public function create()
    {
        // Ambil data kategori untuk dropdown
        $kategoris = KategoriSurat::orderBy('nama_kategori')->get();

        return view('surat_keluars.create', compact('kategoris'));
    }

    /**
     * Menyimpan surat keluar baru
     * URL: POST /surat-keluars
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nomor_agenda'   => 'required|string|max:50',
            'nomor_surat'    => 'required|string|max:100|unique:surat_keluars,nomor_surat',
            'tanggal_surat'  => 'required|date',
            'tujuan_surat'   => 'required|string|max:150',
            'perihal'        => 'required|string|max:200',
            'status'         => 'nullable|in:draf,final,terkirim,dibatalkan',
            'kategori_id'    => 'required|exists:kategori_surats,id',
            'isi_ringkas'    => 'nullable|string',

            // Lampiran bersifat opsional
            'files'          => 'nullable|array',
            'files.*'        => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        // Simpan user yang membuat surat
        $validated['created_by'] = auth()->id() ?? 1;

        // Simpan data surat keluar ke database
        $item = SuratKeluar::create($validated);

        // Upload multi-file lampiran
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('lampirans', 'public');

                // Simpan metadata lampiran ke DB
                $item->lampirans()->create([
                    'path_file' => $path,
                    'nama_asli' => $file->getClientOriginalName(),
                    'mime'      => $file->getClientMimeType(),
                    'ukuran'    => $file->getSize(),
                ]);
            }
        }

        return redirect()
            ->route('surat-keluars.show', $item)
            ->with('success', 'Surat keluar ditambahkan.');
    }

    /**
     * Menampilkan detail surat keluar
     * URL: GET /surat-keluars/{surat_keluar}
     */
    public function show(SuratKeluar $surat_keluar)
    {
        // Load relasi agar detail lengkap
        $surat_keluar->load(['kategori','pembuat','lampirans']);

        return view('surat_keluars.show', compact('surat_keluar'));
    }

    /**
     * Menampilkan form edit surat keluar
     * URL: GET /surat-keluars/{surat_keluar}/edit
     */
    public function edit(SuratKeluar $surat_keluar)
    {
        $kategoris = KategoriSurat::orderBy('nama_kategori')->get();

        return view('surat_keluars.edit', compact('surat_keluar','kategoris'));
    }

    /**
     * Menyimpan perubahan surat keluar
     * URL: PUT/PATCH /surat-keluars/{surat_keluar}
     */
    public function update(Request $request, SuratKeluar $surat_keluar)
    {
        // Validasi data update
        $validated = $request->validate([
            'nomor_agenda'   => 'required|string|max:50',
            'nomor_surat'    => 'required|string|max:100|unique:surat_keluars,nomor_surat,' . $surat_keluar->id,
            'tanggal_surat'  => 'required|date',
            'tujuan_surat'   => 'required|string|max:150',
            'perihal'        => 'required|string|max:200',
            'status'         => 'nullable|in:draf,final,terkirim,dibatalkan',
            'kategori_id'    => 'required|exists:kategori_surats,id',
            'isi_ringkas'    => 'nullable|string',

            'files'          => 'nullable|array',
            'files.*'        => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        // Update data utama surat keluar
        $surat_keluar->update($validated);

        // Upload lampiran tambahan jika ada
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('lampirans', 'public');

                $surat_keluar->lampirans()->create([
                    'path_file' => $path,
                    'nama_asli' => $file->getClientOriginalName(),
                    'mime'      => $file->getClientMimeType(),
                    'ukuran'    => $file->getSize(),
                ]);
            }
        }

        return redirect()
            ->route('surat-keluars.show', $surat_keluar)
            ->with('success', 'Surat keluar diperbarui.');
    }

    /**
     * Menghapus surat keluar
     * URL: DELETE /surat-keluars/{surat_keluar}
     */
    public function destroy(SuratKeluar $surat_keluar)
    {
        // Hapus file fisik lampiran terlebih dahulu
        foreach ($surat_keluar->lampirans as $l) {
            if ($l->path_file && Storage::disk('public')->exists($l->path_file)) {
                Storage::disk('public')->delete($l->path_file);
            }
        }

        // Hapus data surat keluar
        $surat_keluar->delete();

        return redirect()
            ->route('surat-keluars.index')
            ->with('success', 'Surat keluar dihapus.');
    }
}
