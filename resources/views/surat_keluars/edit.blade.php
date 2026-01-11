@extends('layouts.app')
@section('title', 'Edit Surat Keluar')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Edit Surat Keluar</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ route('surat-keluars.update', $surat_keluar) }}">
            @csrf @method('PUT')
            @include('surat_keluars._form', ['surat_keluar' => $surat_keluar, 'kategoris' => $kategoris])

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-warning">Perbarui</button>
                <a class="btn btn-secondary" href="{{ route('surat-keluars.show', $surat_keluar) }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
