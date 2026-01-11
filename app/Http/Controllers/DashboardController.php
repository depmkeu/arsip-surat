<?php

namespace App\Http\Controllers;

use App\Models\AgendaKegiatan;
use App\Models\Disposisi;
use App\Models\Lampiran;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Models\KategoriSurat;
use App\Models\JenisAgenda;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * __invoke() artinya controller ini hanya punya 1 fungsi utama.
     * Jadi route-nya bisa ditulis: Route::get('/dashboard', DashboardController::class)
     * Laravel otomatis memanggil method __invoke()
     */
    public function __invoke()
    {
        // Ambil user yang sedang login
        $user = auth()->user();

        // Cek role user (admin / staff / mahasiswa)
        $isMahasiswa = $user && method_exists($user, 'isMahasiswa') && $user->isMahasiswa();
        $isAdmin     = $user && ($user->role === 'admin');
        $isStaff     = $user && ($user->role === 'staff');

        // =======================
        // BASE QUERIES
        // =======================
        // Buat query dasar (belum dieksekusi karena belum ada ->get() / ->count())
        // Ini membantu biar query bisa dipakai ulang dan gampang dikondisikan per role.
        $suratMasukQuery  = SuratMasuk::query();
        $suratKeluarQuery = SuratKeluar::query();
        $disposisiQuery   = Disposisi::query();
        $agendaQuery      = AgendaKegiatan::query();
        $lampiranQuery    = Lampiran::query();

        // =======================
        // MAHASISWA: BATASI DATA SENDIRI
        // =======================
        if ($isMahasiswa) {

            // Mahasiswa hanya boleh lihat surat masuk yang dia buat sendiri
            $suratMasukQuery->where('created_by', $user->id);

            // Lampiran → karena lampiran polymorphic (lampiranable),
            // maka kita filter lampiran yang nempel ke SuratMasuk milik mahasiswa ini.
            $lampiranQuery->whereHasMorph('lampiranable', [SuratMasuk::class], function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }

        // =======================
        // STATS (angka ringkas)
        // =======================
        // clone dipakai supaya query dasar tidak "ketempelan" ketika dipakai berkali-kali.
        // Kalau tidak clone, query yang sama bisa berubah-ubah dan hasilnya bisa salah.
        $stats = [
            'surat_masuk'  => (clone $suratMasukQuery)->count(), // mahasiswa = jumlah pengajuan sendiri
            'surat_keluar' => $isMahasiswa ? null : (clone $suratKeluarQuery)->count(),
            'disposisi'    => $isMahasiswa ? null : (clone $disposisiQuery)->count(),
            'agenda'       => $isMahasiswa ? null : (clone $agendaQuery)->count(),
            'lampiran'     => (clone $lampiranQuery)->count(), // mahasiswa = lampiran surat masuk miliknya saja
        ];

        // =======================
        // BADGES (notifikasi kecil)
        // =======================
        // Badge hanya untuk staff/admin, karena mahasiswa tidak mengelola disposisi/agenda.
        $badges = [
            'surat_masuk_baru'     => null,
            'surat_masuk_diproses' => null,
            'agenda_hari_ini'      => null,
            'agenda_minggu_ini'    => null,
        ];

        if (!$isMahasiswa) {
            // jumlah surat masuk yang statusnya masih "baru"
            $badges['surat_masuk_baru']     = SuratMasuk::where('status_disposisi', 'baru')->count();

            // jumlah surat masuk yang sedang diproses
            $badges['surat_masuk_diproses'] = SuratMasuk::where('status_disposisi', 'diproses')->count();

            // hitung agenda hari ini dan minggu ini
            $today   = Carbon::today();
            $weekEnd = Carbon::now()->endOfWeek();

            $badges['agenda_hari_ini']   = AgendaKegiatan::whereDate('waktu_mulai', $today)->count();
            $badges['agenda_minggu_ini'] = AgendaKegiatan::whereBetween('waktu_mulai', [$today, $weekEnd])->count();
        }

        // =======================
        // ADMIN EXTRA (khusus admin)
        // =======================
        $adminStats = [
            'total_user'         => null,
            'total_kategori'     => null,
            'total_jenis_agenda' => null,
            'disposisi_pending'  => null,
        ];

        if ($isAdmin) {
            // admin dapat info tambahan sebagai "master data overview"
            $adminStats['total_user']         = User::count();
            $adminStats['total_kategori']     = KategoriSurat::count();
            $adminStats['total_jenis_agenda'] = JenisAgenda::count();

            // disposisi pending: status yang belum selesai
            $adminStats['disposisi_pending']  = Disposisi::whereIn('status', ['baru', 'diproses'])->count();
        }

        // =======================
        // RECENT DATA (data terbaru)
        // =======================
        // Recent surat masuk: mahasiswa melihat suratnya sendiri, admin/staff melihat semua
        $recentSuratMasuk = (clone $suratMasukQuery)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // default kosong (koleksi kosong) untuk menghindari error di view
        $recentSuratKeluar = collect();
        $recentDisposisi   = collect();
        $recentAgenda      = collect();
        $upcomingAgenda    = collect();

        if (!$isMahasiswa) {
            // admin/staff bisa lihat data operasional lain
            $recentSuratKeluar = (clone $suratKeluarQuery)->orderByDesc('tanggal_surat')->limit(5)->get();
            $recentDisposisi   = (clone $disposisiQuery)->orderByDesc('tanggal')->limit(5)->get();
            $recentAgenda      = (clone $agendaQuery)->orderByDesc('waktu_mulai')->limit(5)->get();

            // upcoming agenda: agenda yang akan datang
            $upcomingAgenda = AgendaKegiatan::query()
                ->where('waktu_mulai', '>=', now())
                ->orderBy('waktu_mulai')
                ->limit(5)
                ->get();
        }

        // kirim semua variable ke view dashboard.blade.php
        return view('dashboard', compact(
            'stats',
            'badges',
            'adminStats',
            'isAdmin',
            'isStaff',
            'isMahasiswa',
            'recentSuratMasuk',
            'recentSuratKeluar',
            'recentDisposisi',
            'recentAgenda',
            'upcomingAgenda'
        ));
    }
}
