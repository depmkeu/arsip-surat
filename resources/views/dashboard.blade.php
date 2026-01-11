@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h3 class="mb-0">Dashboard</h3>
        <div class="text-muted">Ringkasan cepat aktivitas dan data surat.</div>
    </div>
</div>

{{-- =======================
     ROW 1: KARTU UTAMA
======================= --}}
<div class="row g-3">

    {{-- =======================
         MAHASISWA: CUMA PENGAJUAN + LAMPIRAN
    ======================= --}}
    @if($isMahasiswa)

        <div class="col-md-6">
            <div class="card p-3">
                <div class="text-muted">Pengajuan Surat</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['surat_masuk'] }}</div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-masuks.index') }}">Lihat</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <div class="text-muted">Lampiran</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['lampiran'] }}</div>
                    <span class="badge text-bg-light">Total file</span>
                </div>
            </div>
        </div>

    {{-- =======================
         STAFF/ADMIN: LENGKAP
    ======================= --}}
    @else

        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted">Surat Masuk</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['surat_masuk'] }}</div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-masuks.index') }}">Lihat</a>
                </div>
                <div class="text-muted small mt-1">
                    Baru: {{ $badges['surat_masuk_baru'] }} |
                    Diproses: {{ $badges['surat_masuk_diproses'] }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted">Surat Keluar</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['surat_keluar'] }}</div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-keluars.index') }}">Lihat</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted">Agenda</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['agenda'] }}</div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('agenda-kegiatans.index') }}">Lihat</a>
                </div>
                <div class="text-muted small mt-1">
                    Hari ini: {{ $badges['agenda_hari_ini'] }} |
                    Minggu ini: {{ $badges['agenda_minggu_ini'] }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted">Lampiran</div>
                <div class="d-flex align-items-end justify-content-between">
                    <div class="fs-2 fw-bold">{{ $stats['lampiran'] }}</div>
                    <span class="badge text-bg-light">Total file</span>
                </div>
            </div>
        </div>

    @endif
</div>

{{-- =======================
     ROW 2: ADMIN EXTRA
======================= --}}
@if($isAdmin)
<div class="row g-3 mt-1">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Total User</div>
            <div class="d-flex align-items-end justify-content-between">
                <div class="fs-2 fw-bold">{{ $adminStats['total_user'] }}</div>
                <span class="badge text-bg-light">System</span>
            </div>
            <div class="text-muted small mt-1">Pengelolaan akun & role</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Kategori Surat</div>
            <div class="d-flex align-items-end justify-content-between">
                <div class="fs-2 fw-bold">{{ $adminStats['total_kategori'] }}</div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('kategori-surats.index') }}">Kelola</a>
            </div>
            <div class="text-muted small mt-1">Master data persuratan</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Jenis Agenda</div>
            <div class="d-flex align-items-end justify-content-between">
                <div class="fs-2 fw-bold">{{ $adminStats['total_jenis_agenda'] }}</div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('jenis-agendas.index') }}">Kelola</a>
            </div>
            <div class="text-muted small mt-1">Master data agenda</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Disposisi Pending</div>
            <div class="d-flex align-items-end justify-content-between">
                <div class="fs-2 fw-bold">{{ $adminStats['disposisi_pending'] }}</div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('disposisis.index') }}">Pantau</a>
            </div>
            <div class="text-muted small mt-1">Status: baru / diproses</div>
        </div>
    </div>
</div>
@endif

{{-- =======================
     TABLES
======================= --}}
<div class="row g-3 mt-1">

    {{-- kiri: mahasiswa = Pengajuan Terbaru, staff/admin = Surat Masuk Terbaru --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header fw-semibold">
                {{ $isMahasiswa ? 'Pengajuan Terbaru' : 'Surat Masuk Terbaru' }}
            </div>

            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                    <tr>
                        @if(!$isMahasiswa)
                            <th>No Agenda</th>
                            <th>Asal</th>
                        @else
                            <th>Kategori</th>
                        @endif
                        <th>Perihal</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentSuratMasuk as $row)
                        <tr>
                            @if(!$isMahasiswa)
                                <td>{{ $row->nomor_agenda }}</td>
                                <td>{{ $row->asal_surat }}</td>
                            @else
                                <td>{{ $row->kategori?->nama_kategori }}</td>
                            @endif

                            <td class="fw-semibold">{{ $row->perihal }}</td>
                            <td>
                                <span class="badge-status badge-{{ $row->status_disposisi ?? 'baru' }}">
                                    {{ ucfirst($row->status_disposisi ?? 'baru') }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-masuks.show', $row) }}">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isMahasiswa ? 4 : 5 }}" class="text-center text-muted py-3">
                                Belum ada data.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- kanan: hanya staff/admin --}}
    @unless($isMahasiswa)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header fw-semibold">Agenda Terdekat</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Mulai</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($upcomingAgenda as $a)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($a->waktu_mulai)->format('d-m-Y H:i') }}</td>
                            <td class="fw-semibold">{{ $a->nama_kegiatan }}</td>
                            <td>
                                <span class="badge-status badge-{{ $a->status ?? 'direncanakan' }}">
                                    {{ ucfirst($a->status ?? 'direncanakan') }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('agenda-kegiatans.show', $a) }}">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada agenda.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endunless

</div>
@endsection
