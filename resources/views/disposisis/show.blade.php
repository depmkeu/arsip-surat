@extends('layouts.app')
@section('title', 'Detail Disposisi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detail Disposisi</h3>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-warning" href="{{ route('disposisis.edit', $disposisi) }}">Edit</a>
        <a class="btn btn-secondary" href="{{ route('disposisis.index') }}">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-muted">Surat Masuk</div>
                <div>
                    <a href="{{ route('surat-masuks.show', $disposisi->suratMasuk) }}">
                        #{{ $disposisi->surat_masuk_id }} - {{ $disposisi->suratMasuk?->perihal }}
                    </a>
                </div>
            </div>

            <div class="col-md-3"><div class="text-muted">Dari</div><div class="fw-semibold">{{ $disposisi->dariUser?->name }}</div></div>
            <div class="col-md-3"><div class="text-muted">Ke</div><div class="fw-semibold">{{ $disposisi->keUser?->name }}</div></div>

            <div class="col-md-4"><div class="text-muted">Tanggal</div><div>{{ $disposisi->tanggal?->format('d-m-Y H:i') }}</div></div>
            <div class="col-md-4"><div class="text-muted">Status</div><div><span class="badge bg-secondary">{{ $disposisi->status }}</span></div></div>

            <div class="col-12">
                <div class="text-muted">Catatan</div>
                <div class="border rounded p-3 bg-light">{!! nl2br(e($disposisi->catatan)) !!}</div>
            </div>
        </div>
    </div>
</div>
@endsection
