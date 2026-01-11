@extends('layouts.app')
@section('title', 'Tambah Surat Keluar')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Tambah Surat Keluar</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ route('surat-keluars.store') }}">
            @csrf
            @include('surat_keluars._form', ['kategoris' => $kategoris])
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a class="btn btn-secondary" href="{{ route('surat-keluars.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
