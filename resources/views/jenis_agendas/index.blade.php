@extends('layouts.app')
@section('title', 'Jenis Agenda')

@section('content')
@php
  $isAdmin = auth()->user()?->role === 'admin';
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Jenis Agenda</h3>

  @if($isAdmin)
    <a href="{{ route('jenis-agendas.create') }}" class="btn btn-success">+ Tambah</a>
  @endif
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0">
      <thead class="table-dark">
        <tr>
          <th style="width:60px">#</th>
          <th>Nama</th>
          <th>Deskripsi</th>
          @if($isAdmin)
            <th style="width:200px">Aksi</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($data as $row)
          <tr>
            <td>{{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}</td>
            <td class="fw-semibold">{{ $row->nama_jenis }}</td>
            <td>{{ $row->deskripsi }}</td>

            @if($isAdmin)
              <td class="d-flex gap-2">
                <a class="btn btn-sm btn-primary" href="{{ route('jenis-agendas.show', $row) }}">Detail</a>
                <a class="btn btn-sm btn-warning" href="{{ route('jenis-agendas.edit', $row) }}">Edit</a>
                <form method="POST"
                      action="{{ route('jenis-agendas.destroy', $row) }}"
                      onsubmit="return confirm('Hapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ $isAdmin ? 4 : 3 }}" class="text-center text-muted py-4">
              Belum ada data
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $data->links() }}
</div>
@endsection
