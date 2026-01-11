@extends('layouts.app')
@section('title', auth()->user()?->isMahasiswa() ? 'Ajukan Surat' : 'Tambah Surat Masuk')

@section('content')
@php
  $isMahasiswa = auth()->user()?->isMahasiswa();
@endphp

<div class="card">
  <div class="card-header">
    {{ $isMahasiswa ? 'Ajukan Permohonan Surat' : 'Tambah Surat Masuk' }}
  </div>

  <div class="card-body">
    <form method="POST"
          action="{{ route('surat-masuks.store') }}"
          enctype="multipart/form-data">
      @csrf

      @include('surat_masuks._form', ['item' => null])

      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>

        @if($isMahasiswa)
          <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        @else
          <a href="{{ route('surat-masuks.index') }}" class="btn btn-secondary">Kembali</a>
        @endif
      </div>
    </form>
  </div>
</div>
@endsection
