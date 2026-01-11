@extends('layouts.app')
@section('title', 'Surat Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Surat Keluar</h3>
    <a class="btn btn-primary" href="{{ route('surat-keluars.create') }}">+ Tambah</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>No Surat</th>
                <th>No Agenda</th>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Status</th>
                <th>Kategori</th>
                <th width="190">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}</td>
                    <td class="fw-semibold">{{ $row->nomor_surat }}</td>
                    <td>{{ $row->nomor_agenda }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_surat)->format('d-m-Y') }}</td>
                    <td>{{ $row->tujuan_surat }}</td>
                    <td>{{ $row->perihal }}</td>
                    <td><span class="badge bg-secondary">{{ $row->status }}</span></td>
                    <td>{{ $row->kategori?->nama_kategori }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-keluars.show', $row) }}">Lihat</a>
                        <a class="btn btn-sm btn-outline-warning" href="{{ route('surat-keluars.edit', $row) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('surat-keluars.destroy', $row) }}"
                              onsubmit="return confirm('Hapus surat keluar ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection
