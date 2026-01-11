@extends('layouts.app')
@section('title', 'Detail Agenda')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Agenda</h3>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-warning" href="{{ route('agenda-kegiatans.edit', $agenda_kegiatan) }}">Edit</a>
        <a class="btn btn-secondary" href="{{ route('agenda-kegiatans.index') }}">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <div class="text-muted">Nama</div>
                <div class="fw-semibold">{{ $agenda_kegiatan->nama_kegiatan }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted">Jenis</div>
                <div>{{ $agenda_kegiatan->jenisAgenda?->nama_jenis }}</div>
            </div>

            <div class="col-md-4">
                <div class="text-muted">Mulai</div>
                <div>{{ $agenda_kegiatan->waktu_mulai?->format('d-m-Y H:i') }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted">Selesai</div>
                <div>{{ $agenda_kegiatan->waktu_selesai?->format('d-m-Y H:i') ?? '-' }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted">Status</div>
                <div><span class="badge bg-secondary">{{ $agenda_kegiatan->status }}</span></div>
            </div>

            <div class="col-md-6">
                <div class="text-muted">Tempat</div>
                <div>{{ $agenda_kegiatan->tempat ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted">Relasi Surat</div>
                <div>
                    @if($agenda_kegiatan->suratMasuk)
                        <a href="{{ route('surat-masuks.show', $agenda_kegiatan->suratMasuk) }}">
                            Surat Masuk #{{ $agenda_kegiatan->suratMasuk->id }} - {{ $agenda_kegiatan->suratMasuk->perihal }}
                        </a>
                    @elseif($agenda_kegiatan->suratKeluar)
                        <a href="{{ route('surat-keluars.show', $agenda_kegiatan->suratKeluar) }}">
                            Surat Keluar #{{ $agenda_kegiatan->suratKeluar->id }} - {{ $agenda_kegiatan->suratKeluar->perihal }}
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </div>
            </div>

            <div class="col-12">
                <div class="text-muted">Keterangan</div>
                <div class="border rounded p-3 bg-light">{!! nl2br(e($agenda_kegiatan->keterangan)) !!}</div>
            </div>
        </div>
    </div>
</div>
@endsection
