<?php

namespace App\Http\Controllers;

// Form Request → khusus untuk validasi
use App\Http\Requests\StoreAgendaKegiatanRequest;
use App\Http\Requests\UpdateAgendaKegiatanRequest;

// Model-model yang berhubungan dengan Agenda Kegiatan
use App\Models\AgendaKegiatan;
use App\Models\JenisAgenda;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class AgendaKegiatanController extends Controller
{
    /**
     * Menampilkan daftar agenda kegiatan
     * URL: GET /agenda-kegiatans
     */
    public function index()
    {
        // Ambil data agenda + relasinya
        // with() → eager loading (biar query lebih efisien)
        $data = AgendaKegiatan::with([
                'jenisAgenda',   // relasi ke jenis agenda
                'suratMasuk',    // relasi ke surat masuk
                'suratKeluar',   // relasi ke surat keluar
                'pembuat'        // relasi ke user pembuat
            ])
            ->orderByDesc('waktu_mulai') // agenda terbaru di atas
            ->paginate(10);              // pagination 10 data per halaman

        // Kirim data ke view index
        return view('agenda_kegiatans.index', compact('data'));
    }

    /**
     * Menampilkan form tambah agenda
     * URL: GET /agenda-kegiatans/create
     */
    public function create()
    {
        // Data untuk dropdown di form
        $jenisAgendas = JenisAgenda::orderBy('nama_jenis')->get();
        $suratMasuks  = SuratMasuk::orderByDesc('tanggal_diterima')->get();
        $suratKeluars = SuratKeluar::orderByDesc('tanggal_surat')->get();

        // Kirim ke view form create
        return view('agenda_kegiatans.create', compact(
            'jenisAgendas',
            'suratMasuks',
            'suratKeluars'
        ));
    }

    /**
     * Menyimpan agenda baru ke database
     * URL: POST /agenda-kegiatans
     */
    public function store(StoreAgendaKegiatanRequest $request)
    {
        // Ambil data yang sudah lolos validasi
        $data = $request->validated();

        // Simpan siapa pembuat agenda (user login)
        $data['created_by'] = auth()->id() ?? 1;

        // Simpan ke database
        $item = AgendaKegiatan::create($data);

        // Redirect ke halaman detail agenda
        return redirect()
            ->route('agenda-kegiatans.show', $item)
            ->with('success', 'Agenda ditambahkan.');
    }

    /**
     * Menampilkan detail satu agenda
     * URL: GET /agenda-kegiatans/{agenda_kegiatan}
     */
    public function show(AgendaKegiatan $agenda_kegiatan)
    {
        // Load relasi agar data lengkap
        $agenda_kegiatan->load([
            'jenisAgenda',
            'suratMasuk',
            'suratKeluar',
            'pembuat'
        ]);

        // Kirim ke view show
        return view('agenda_kegiatans.show', compact('agenda_kegiatan'));
    }

    /**
     * Menampilkan form edit agenda
     * URL: GET /agenda-kegiatans/{agenda_kegiatan}/edit
     */
    public function edit(AgendaKegiatan $agenda_kegiatan)
    {
        // Data untuk dropdown
        $jenisAgendas = JenisAgenda::orderBy('nama_jenis')->get();
        $suratMasuks  = SuratMasuk::orderByDesc('tanggal_diterima')->get();
        $suratKeluars = SuratKeluar::orderByDesc('tanggal_surat')->get();

        // Kirim agenda + data pendukung ke view edit
        return view('agenda_kegiatans.edit', compact(
            'agenda_kegiatan',
            'jenisAgendas',
            'suratMasuks',
            'suratKeluars'
        ));
    }

    /**
     * Menyimpan perubahan agenda
     * URL: PUT/PATCH /agenda-kegiatans/{agenda_kegiatan}
     */
    public function update(UpdateAgendaKegiatanRequest $request, AgendaKegiatan $agenda_kegiatan)
    {
        // Update data agenda dengan data valid
        $agenda_kegiatan->update($request->validated());

        // Redirect ke detail agenda
        return redirect()
            ->route('agenda-kegiatans.show', $agenda_kegiatan)
            ->with('success', 'Agenda diperbarui.');
    }

    /**
     * Menghapus agenda
     * URL: DELETE /agenda-kegiatans/{agenda_kegiatan}
     */
    public function destroy(AgendaKegiatan $agenda_kegiatan)
    {
        // Hapus data agenda
        $agenda_kegiatan->delete();

        // Kembali ke halaman list
        return redirect()
            ->route('agenda-kegiatans.index')
            ->with('success', 'Agenda dihapus.');
    }
}
