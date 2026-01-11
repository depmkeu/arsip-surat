@extends('layouts.app')
@section('title', 'Agenda Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Agenda Kegiatan</h3>
    <a class="btn btn-primary" href="{{ route('agenda-kegiatans.create') }}">+ Tambah</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Status</th>
                <th>Relasi Surat</th>
                <th width="190">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}</td>
                    <td class="fw-semibold">{{ $row->nama_kegiatan }}</td>
                    <td>{{ $row->jenisAgenda?->nama_jenis }}</td>
                    <td>{{ $row->waktu_mulai?->format('d-m-Y H:i') }}</td>
                    <td>{{ $row->waktu_selesai?->format('d-m-Y H:i') ?? '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $row->status }}</span></td>
                    <td>
                        @if($row->surat_masuk_id)
                            <span class="badge bg-info">Surat Masuk #{{ $row->surat_masuk_id }}</span>
                        @elseif($row->surat_keluar_id)
                            <span class="badge bg-warning text-dark">Surat Keluar #{{ $row->surat_keluar_id }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('agenda-kegiatans.show', $row) }}">Lihat</a>
                        <a class="btn btn-sm btn-outline-warning" href="{{ route('agenda-kegiatans.edit', $row) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('agenda-kegiatans.destroy', $row) }}"
                              onsubmit="return confirm('Hapus agenda ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection
