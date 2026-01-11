@extends('layouts.app')
@section('title', 'Tambah Disposisi')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Tambah Disposisi</div>
    <div class="card-body">
        <form method="POST" action="{{ route('disposisis.store') }}">
            @csrf
            @include('disposisis._form', compact('suratMasuks','users'))
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a class="btn btn-secondary" href="{{ route('disposisis.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
