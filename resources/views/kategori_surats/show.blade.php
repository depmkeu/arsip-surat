@extends('layouts.app')
@section('title', 'Detail Kategori Surat')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Detail Kategori Surat</div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Nama</dt>
      <dd class="col-sm-9">{{ $kategori_surat->nama_kategori }}</dd>

      <dt class="col-sm-3">Deskripsi</dt>
      <dd class="col-sm-9">{{ $kategori_surat->deskripsi }}</dd>
    </dl>
  </div>
  <div class="card-footer d-flex gap-2">
    <a href="{{ route('kategori-surats.edit', $kategori_surat) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('kategori-surats.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
