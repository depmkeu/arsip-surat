<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    /**
     * Guard / pengaman data:
     * - Mahasiswa hanya boleh mengakses surat masuk miliknya sendiri
     * - Admin & Staff bebas
     */
    private function guardOwner(SuratMasuk $surat_masuk): void
    {
        $user = auth()->user();

        // Kalau user mahasiswa dan bukan pemilik surat → tolak
        if ($user && $user->isMahasiswa() && $surat_masuk->created_by !== $user->id) {
            abort(403); // Forbidden
        }
    }

    /**
     * Menampilkan daftar surat masuk
     * URL: GET /surat-masuks
     */
    public function index()
    {
        $user = auth()->user();

        // Query dasar + eager loading relasi
        $query = SuratMasuk::with(['kategori','pembuat'])
            // Trick SQL: data tanpa tanggal_diterima ditaruh paling bawah
            ->orderByRaw('tanggal_diterima IS NULL')
            ->orderByDesc('tanggal_diterima')
            ->orderByDesc('created_at');

        // Kalau mahasiswa → hanya lihat surat yang dia ajukan
        if ($user && $user->isMahasiswa()) {
            $query->where('created_by', $user->id);
        }

        $data = $query->paginate(10);
        return view('surat_masuks.index', compact('data'));
    }

    /**
     * Form tambah surat masuk
     * URL: GET /surat-masuks/create
     */
    public function create()
    {
        // Ambil kategori untuk dropdown
        $kategoris = KategoriSurat::orderBy('nama_kategori')->get();

        return view('surat_masuks.create', compact('kategoris'));
    }

    /**
     * Simpan surat masuk baru
     * URL: POST /surat-masuks
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $isMahasiswa = $user && $user->isMahasiswa();

        /**
         * PERBEDAAN LOGIC BERDASARKAN ROLE
         */
        if ($isMahasiswa) {
            // =========================
            // MAHASISWA → PENGAJUAN SURAT
            // =========================
            $validated = $request->validate([
                'kategori_id'        => 'required|exists:kategori_surats,id',
                'perihal'            => 'required|string|max:200',
                'tujuan_surat'       => 'required|string|max:200',
                'tanggal_dibutuhkan' => 'nullable|date',
                'isi_ringkas'        => 'nullable|string',

                'lampiran'           => 'nullable|array',
                'lampiran.*'         => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
            ]);

            // Status awal otomatis
            $validated['status_disposisi'] = 'baru';
            $validated['created_by']       = $user->id;

            // Tanggal pengajuan (bukan tanggal diterima resmi)
            $validated['tanggal_pengajuan'] = now()->toDateString();

        } else {
            // =========================
            // ADMIN / STAFF → DATA RESMI
            // =========================
            $validated = $request->validate([
                'nomor_agenda'      => 'required|string|max:50',
                'nomor_surat_asal'  => 'required|string|max:150',
                'tanggal_surat'     => 'required|date',
                'tanggal_diterima'  => 'required|date|after_or_equal:tanggal_surat|before_or_equal:today',
                'asal_surat'        => 'required|string|max:150',
                'perihal'           => 'required|string|max:200',
                'tujuan_surat'      => 'nullable|string|max:200',
                'tanggal_dibutuhkan'=> 'nullable|date',
                'kategori_id'       => 'required|exists:kategori_surats,id',
                'isi_ringkas'       => 'nullable|string',
                'status_disposisi'  => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',

                'lampiran'          => 'nullable|array',
                'lampiran.*'        => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
            ]);

            $validated['created_by'] = $user?->id ?? 1;
            $validated['status_disposisi'] = $validated['status_disposisi'] ?? 'baru';
        }

        // Simpan surat masuk
        $item = SuratMasuk::create($validated);

        // =========================
        // SIMPAN LAMPIRAN
        // =========================
        if ($request->hasFile('lampiran')) {
            foreach ((array) $request->file('lampiran') as $file) {
                $path = $file->store('lampirans', 'public');

                $item->lampirans()->create([
                    'path_file' => $path,
                    'nama_asli' => $file->getClientOriginalName(),
                    'mime'      => $file->getClientMimeType(),
                    'ukuran'    => $file->getSize(),
                ]);
            }
        }

        return redirect()
            ->route('surat-masuks.show', $item)
            ->with(
                'success',
                $isMahasiswa
                    ? 'Pengajuan surat berhasil dikirim.'
                    : 'Surat masuk ditambahkan.'
            );
    }

    /**
     * Detail surat masuk
     * URL: GET /surat-masuks/{id}
     */
    public function show(SuratMasuk $surat_masuk)
    {
        // Cek hak akses
        $this->guardOwner($surat_masuk);

        // Load relasi lengkap
        $surat_masuk->load([
            'kategori',
            'pembuat',
            'disposisis.keUser',
            'disposisis.dariUser',
            'lampirans'
        ]);

        return view('surat_masuks.show', compact('surat_masuk'));
    }

    /**
     * Form edit surat masuk
     * URL: GET /surat-masuks/{id}/edit
     */
    public function edit(SuratMasuk $surat_masuk)
    {
        $this->guardOwner($surat_masuk);

        $kategoris = KategoriSurat::orderBy('nama_kategori')->get();

        return view('surat_masuks.edit', compact('surat_masuk','kategoris'));
    }

    /**
     * Update surat masuk
     * URL: PUT/PATCH /surat-masuks/{id}
     */
    public function update(Request $request, SuratMasuk $surat_masuk)
    {
        $this->guardOwner($surat_masuk);

        $user = auth()->user();
        $isMahasiswa = $user && $user->isMahasiswa();

        // Validasi berdasarkan role (mirip store)
        if ($isMahasiswa) {
            $validated = $request->validate([
                'kategori_id'        => 'required|exists:kategori_surats,id',
                'perihal'            => 'required|string|max:200',
                'tujuan_surat'       => 'required|string|max:200',
                'tanggal_dibutuhkan' => 'nullable|date',
                'isi_ringkas'        => 'nullable|string',

                'lampiran'           => 'nullable|array',
                'lampiran.*'         => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
            ]);
        } else {
            $validated = $request->validate([
                'nomor_agenda'      => 'required|string|max:50',
                'nomor_surat_asal'  => 'required|string|max:150',
                'tanggal_surat'     => 'required|date',
                'tanggal_diterima'  => 'required|date|after_or_equal:tanggal_surat|before_or_equal:today',
                'asal_surat'        => 'required|string|max:150',
                'perihal'           => 'required|string|max:200',
                'tujuan_surat'      => 'nullable|string|max:200',
                'tanggal_dibutuhkan'=> 'nullable|date',
                'kategori_id'       => 'required|exists:kategori_surats,id',
                'isi_ringkas'       => 'nullable|string',
                'status_disposisi'  => 'nullable|in:baru,dibaca,diproses,selesai,ditolak',

                'lampiran'          => 'nullable|array',
                'lampiran.*'        => 'file|max:5120|mimes:pdf,jpg,jpeg,png',
            ]);
        }

        // Update data utama
        $surat_masuk->update($validated);

        // Tambah lampiran baru (tidak menghapus yang lama)
        if ($request->hasFile('lampiran')) {
            foreach ((array) $request->file('lampiran') as $file) {
                $path = $file->store('lampirans', 'public');

                $surat_masuk->lampirans()->create([
                    'path_file' => $path,
                    'nama_asli' => $file->getClientOriginalName(),
                    'mime'      => $file->getClientMimeType(),
                    'ukuran'    => $file->getSize(),
                ]);
            }
        }

        return redirect()
            ->route('surat-masuks.show', $surat_masuk)
            ->with('success', 'Surat masuk diperbarui.');
    }

    /**
     * Hapus surat masuk
     * URL: DELETE /surat-masuks/{id}
     */
    public function destroy(SuratMasuk $surat_masuk)
    {
        $this->guardOwner($surat_masuk);

        // Pastikan lampiran sudah di-load
        $surat_masuk->loadMissing('lampirans');

        // Hapus file fisik
        foreach ($surat_masuk->lampirans as $l) {
            if ($l->path_file && Storage::disk('public')->exists($l->path_file)) {
                Storage::disk('public')->delete($l->path_file);
            }
        }

        // Hapus data utama
        $surat_masuk->delete();

        return redirect()
            ->route('surat-masuks.index')
            ->with('success', 'Surat masuk dihapus.');
    }
}
