@extends('layouts.app')
@section('title', 'Detail Jenis Agenda')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Detail Jenis Agenda</div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Nama</dt>
      <dd class="col-sm-9">{{ $jenis_agenda->nama_jenis }}</dd>

      <dt class="col-sm-3">Deskripsi</dt>
      <dd class="col-sm-9">{{ $jenis_agenda->deskripsi }}</dd>
    </dl>
  </div>
  <div class="card-footer d-flex gap-2">
    <a href="{{ route('jenis-agendas.edit', $jenis_agenda) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('jenis-agendas.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
