@extends('layouts.app')
@section('title', auth()->user()?->isMahasiswa() ? 'Edit Pengajuan' : 'Edit Surat Masuk')

@section('content')
@php
  $isMahasiswa = auth()->user()?->isMahasiswa();
@endphp

<div class="card">
  <div class="card-header">
    {{ $isMahasiswa ? 'Edit Pengajuan Surat' : 'Edit Surat Masuk' }}
  </div>

  <div class="card-body">
    <form method="POST" enctype="multipart/form-data" action="{{ route('surat-masuks.update', $surat_masuk) }}">
      @csrf
      @method('PUT')

      @include('surat_masuks._form', ['item' => $surat_masuk])

      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-warning">Perbarui</button>

        @if($isMahasiswa)
          <a class="btn btn-secondary" href="{{ route('surat-masuks.index') }}">Kembali</a>
        @else
          <a class="btn btn-secondary" href="{{ route('surat-masuks.show', $surat_masuk) }}">Batal</a>
        @endif
      </div>
    </form>
  </div>
</div>
@endsection
