<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\JenisAgendaController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\AgendaKegiatanController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\LampiranController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard') // kalau sudah login lempar ke dashboard
        : redirect()->route('login'); // kalau belum login lempar ke login
})->name('beranda');

/*
|--------------------------------------------------------------------------
| ROUTE TAMU (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // tampilkan form login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process') // proses autentikasi (cek email & password)
        ->middleware('throttle:10,1'); // maksimal 10 percobaan per 1 menit

    // Register (khusus mahasiswa)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    // Form lupa password
    Route::get('/lupa-password', function () {
        return view('auth.email');
    })->name('password.request');

    // Kirim email reset
    Route::post('/lupa-password', function (Request $request) {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email')); // kirim email berisi link reset jika email valid

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email')->middleware('throttle:5,1'); // maksimal 5 request per 1 menit

    // Form reset pass baru 
    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset', ['token' => $token]);
    })->name('password.reset');

    // Simpan password baru ke database
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // update pass secara aman
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');

});

/*
|--------------------------------------------------------------------------
| ROUTE PENGGUNA (SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ==============================
    // MASTER DATA (KATEGORI & JENIS AGENDA)
    // ==============================

    // Admin + Staff: READ ONLY (index & show)
    Route::middleware('role:admin,staff')->group(function () {
    // resource + only(['index']) -> hanya endpoint list
    Route::resource('kategori-surats', KategoriSuratController::class)
        ->only(['index'])
        ->parameters(['kategori-surats' => 'kategori_surat']);

    Route::resource('jenis-agendas', JenisAgendaController::class)
        ->only(['index'])
        ->parameters(['jenis-agendas' => 'jenis_agenda']);
});

// Admin: FULL CRUD (selain index)
Route::middleware('role:admin')->group(function () {
    Route::resource('kategori-surats', KategoriSuratController::class)
        ->except(['index'])
        ->parameters(['kategori-surats' => 'kategori_surat']);

    Route::resource('jenis-agendas', JenisAgendaController::class)
        ->except(['index'])
        ->parameters(['jenis-agendas' => 'jenis_agenda']);
});

    // ==============================
    // ADMIN + STAFF (OPERASIONAL)
    // ==============================
    Route::middleware('role:admin,staff')->group(function () {

        Route::resource('surat-keluars', SuratKeluarController::class)
            ->parameters(['surat-keluars' => 'surat_keluar']);

        Route::resource('agenda-kegiatans', AgendaKegiatanController::class)
            ->parameters(['agenda-kegiatans' => 'agenda_kegiatan']);

        Route::resource('disposisis', DisposisiController::class)
            ->parameters(['disposisis' => 'disposisi']);
    });

    // ==============================
    // SEMUA ROLE: SURAT MASUK
    // ==============================
    Route::resource('surat-masuks', SuratMasukController::class)
        ->parameters(['surat-masuks' => 'surat_masuk']);

    // ==============================
    // LAMPIRAN
    // ==============================
    Route::post('surat-masuks/{surat_masuk}/lampirans', [LampiranController::class, 'storeForSuratMasuk'])
        ->name('surat-masuks.lampirans.store');

    Route::post('surat-keluars/{surat_keluar}/lampirans', [LampiranController::class, 'storeForSuratKeluar'])
        ->name('surat-keluars.lampirans.store');

    // hapus lampiran by ID
    Route::delete('lampirans/{lampiran}', [LampiranController::class, 'destroy'])
        ->name('lampirans.destroy');

});
