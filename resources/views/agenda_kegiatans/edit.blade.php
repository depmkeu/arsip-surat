@extends('layouts.app')
@section('title', 'Edit Agenda')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Edit Agenda Kegiatan</div>
    <div class="card-body">
        <form method="POST" action="{{ route('agenda-kegiatans.update', $agenda_kegiatan) }}">
            @csrf @method('PUT')
            @include('agenda_kegiatans._form', [
                'agenda_kegiatan' => $agenda_kegiatan,
                'jenisAgendas' => $jenisAgendas,
                'suratMasuks' => $suratMasuks,
                'suratKeluars' => $suratKeluars
            ])

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-warning">Perbarui</button>
                <a class="btn btn-secondary" href="{{ route('agenda-kegiatans.show', $agenda_kegiatan) }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
