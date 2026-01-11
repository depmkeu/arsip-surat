@extends('layouts.app')
@section('title','Detail Pengajuan Surat')

@php
  $u = auth()->user();
  $isMahasiswa = $u?->isMahasiswa();

  // status asli dari DB (enum) -> paksa lowercase untuk jaga-jaga
  $st = strtolower($surat_masuk->status_disposisi ?? 'baru');

  // mahasiswa boleh edit hanya kalau masih "baru"
  $bolehEditMahasiswa = $isMahasiswa && ($st === 'baru');

  // mapping status -> class badge (tanpa label biar tidak bikin kapital)
  $statusClass = [
    'baru'     => 'badge-baru',
    'dibaca'   => 'badge-dibaca',
    'diproses' => 'badge-diproses',
    'selesai'  => 'badge-selesai',
    'ditolak'  => 'badge-ditolak',
  ];

  $cls = $statusClass[$st] ?? 'badge-dibaca';
@endphp

@section('content')
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Detail Pengajuan Surat</span>
    <div class="d-flex gap-2">
      @if(!$isMahasiswa || $bolehEditMahasiswa)
        <a class="btn btn-sm btn-warning" href="{{ route('surat-masuks.edit', $surat_masuk) }}">Edit</a>
      @endif

      <a class="btn btn-sm btn-secondary" href="{{ url()->previous() }}">Kembali</a>
    </div>
  </div>

  <div class="card-body">
    @if(!$isMahasiswa)
      <div class="row">
        <div class="col-md-4"><b>No Agenda:</b> {{ $surat_masuk->nomor_agenda ?? '-' }}</div>
        <div class="col-md-8"><b>No Surat Asal:</b> {{ $surat_masuk->nomor_surat_asal ?? '-' }}</div>
      </div>
      <hr>
      <p class="mb-2"><b>Asal:</b> {{ $surat_masuk->asal_surat ?? '-' }}</p>
    @endif

    <p class="mb-2"><b>Kategori:</b> {{ $surat_masuk->kategori?->nama_kategori ?? '-' }}</p>
    <p class="mb-2"><b>Perihal:</b> {{ $surat_masuk->perihal }}</p>

    @if($surat_masuk->tujuan_surat)
      <p class="mb-2"><b>Tujuan/Pihak dituju:</b> {{ $surat_masuk->tujuan_surat }}</p>
    @endif

    @if($surat_masuk->tanggal_dibutuhkan)
      <p class="mb-2"><b>Tanggal dibutuhkan:</b> {{ \Illuminate\Support\Carbon::parse($surat_masuk->tanggal_dibutuhkan)->format('d-m-Y') }}</p>
    @endif

    @if($surat_masuk->tanggal_pengajuan)
      <p class="mb-2"><b>Tanggal pengajuan:</b> {{ \Illuminate\Support\Carbon::parse($surat_masuk->tanggal_pengajuan)->format('d-m-Y') }}</p>
    @endif

    <p class="mb-2">
      <b>Status:</b>
      {{-- tampil lowercase sesuai enum --}}
      <span class="badge-status {{ $cls }}">{{ $st }}</span>
    </p>

    <p class="mb-0"><b>Isi Ringkas:</b></p>
    <div class="text-muted" style="white-space:pre-wrap;">
      {{ $surat_masuk->isi_ringkas ?: '-' }}
    </div>
  </div>
</div>

{{-- Lampiran --}}
<div class="card mb-3">
  <div class="card-header">Lampiran</div>
  <div class="card-body">
    @if(!$isMahasiswa || $st === 'baru')
      <form method="POST" action="{{ route('surat-masuks.lampirans.store', $surat_masuk) }}"
            enctype="multipart/form-data" class="row g-2">
        @csrf
        <div class="col-md-8">
          <input type="file" name="lampiran[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
          <div class="form-text">Bisa lebih dari 1 file. Maks 5MB / file.</div>
        </div>
        <div class="col-md-4">
          <button class="btn btn-primary w-100">Upload</button>
        </div>
      </form>
      <hr>
    @endif

    <ul class="list-group">
      @forelse($surat_masuk->lampirans as $l)
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div class="text-truncate" style="max-width:75%">
            {{ $l->nama_asli }} <span class="text-muted">({{ $l->mime }})</span>
          </div>

          @if(!$isMahasiswa)
            <form method="POST" action="{{ route('lampirans.destroy', $l) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus lampiran?')">Hapus</button>
            </form>
          @endif
        </li>
      @empty
        <li class="list-group-item text-muted">Belum ada lampiran.</li>
      @endforelse
    </ul>
  </div>
</div>

{{-- Riwayat Disposisi --}}
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Riwayat Disposisi</span>

    @if(!$isMahasiswa)
      <a class="btn btn-sm btn-primary" href="{{ route('disposisis.create', ['surat_masuk_id' => $surat_masuk->id]) }}">
        Tambah Disposisi
      </a>
    @endif
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Dari</th>
            <th>Ke</th>
            <th>Status</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($surat_masuk->disposisis as $d)
            <tr>
              <td>{{ \Illuminate\Support\Carbon::parse($d->tanggal)->format('d-m-Y H:i') }}</td>
              <td>{{ $d->dariUser?->name ?? '-' }}</td>
              <td>{{ $d->keUser?->name ?? '-' }}</td>
              <td>{{ strtolower($d->status) }}</td>
              <td>{{ $d->catatan ?: '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada disposisi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
