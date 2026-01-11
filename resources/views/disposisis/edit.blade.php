@extends('layouts.app')
@section('title', 'Edit Disposisi')

@section('content')
<div class="card">
    <div class="card-header fw-semibold">Edit Disposisi</div>
    <div class="card-body">
        <form method="POST" action="{{ route('disposisis.update', $disposisi) }}">
            @csrf @method('PUT')
            @include('disposisis._form', [
                'disposisi' => $disposisi,
                'suratMasuks' => $suratMasuks,
                'users' => $users
            ])
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-warning">Perbarui</button>
                <a class="btn btn-secondary" href="{{ route('disposisis.show', $disposisi) }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
