@extends('layouts.app')
@section('title', 'Tambah Agenda')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Tambah Agenda Kegiatan</div>
    <div class="card-body">
        <form method="POST" action="{{ route('agenda-kegiatans.store') }}">
            @csrf
            @include('agenda_kegiatans._form', compact('jenisAgendas','suratMasuks','suratKeluars'))
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a class="btn btn-secondary" href="{{ route('agenda-kegiatans.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
