@extends('layouts.app')
@section('title', 'Detail Surat Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Surat Keluar</h3>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-warning" href="{{ route('surat-keluars.edit', $surat_keluar) }}">Edit</a>
        <a class="btn btn-secondary" href="{{ route('surat-keluars.index') }}">Kembali</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><div class="text-muted">Nomor Surat</div><div class="fw-semibold">{{ $surat_keluar->nomor_surat }}</div></div>
            <div class="col-md-6"><div class="text-muted">Nomor Agenda</div><div>{{ $surat_keluar->nomor_agenda }}</div></div>

            <div class="col-md-4"><div class="text-muted">Tanggal</div><div>{{ \Illuminate\Support\Carbon::parse($surat_keluar->tanggal_surat)->format('d-m-Y') }}</div></div>
            <div class="col-md-4"><div class="text-muted">Status</div><div><span class="badge bg-secondary">{{ $surat_keluar->status }}</span></div></div>
            <div class="col-md-4"><div class="text-muted">Kategori</div><div>{{ $surat_keluar->kategori?->nama_kategori }}</div></div>

            <div class="col-md-6"><div class="text-muted">Tujuan</div><div>{{ $surat_keluar->tujuan_surat }}</div></div>
            <div class="col-md-6"><div class="text-muted">Perihal</div><div>{{ $surat_keluar->perihal }}</div></div>

            <div class="col-12">
                <div class="text-muted">Isi Ringkas</div>
                <div class="border rounded p-3 bg-light">{!! nl2br(e($surat_keluar->isi_ringkas)) !!}</div>
            </div>
        </div>
    </div>
</div>

{{-- Lampiran --}}
<div class="card">
    <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
        <span>Lampiran</span>
    </div>
    <div class="card-body">

        <form class="row g-2 mb-3" method="POST" enctype="multipart/form-data"
              action="{{ route('surat-keluars.lampirans.store', $surat_keluar) }}">
            @csrf
            <div class="col-md-8">
                <input type="file" name="file" class="form-control" required>
                <div class="form-text">Max 5MB</div>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100">Upload</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
                <thead>
                <tr>
                    <th>Nama</th>
                    <th>MIME</th>
                    <th>Ukuran</th>
                    <th width="140">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($surat_keluar->lampirans as $l)
                    <tr>
                        <td>{{ $l->nama_asli }}</td>
                        <td>{{ $l->mime }}</td>
                        <td>{{ number_format(($l->ukuran ?? 0)/1024, 1) }} KB</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                               href="{{ asset('storage/'.$l->path_file) }}" target="_blank">Buka</a>

                            <form class="d-inline" method="POST"
                                  action="{{ route('lampirans.destroy', $l) }}"
                                  onsubmit="return confirm('Hapus lampiran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-3">Belum ada lampiran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
