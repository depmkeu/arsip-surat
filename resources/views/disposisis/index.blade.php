@extends('layouts.app')
@section('title', 'Disposisi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Disposisi</h3>
    <a class="btn btn-primary" href="{{ route('disposisis.create') }}">+ Tambah</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Surat Masuk</th>
                <th>Dari</th>
                <th>Ke</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th width="190">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}</td>
                    <td>
                        @if($row->suratMasuk)
                            <a href="{{ route('surat-masuks.show', $row->suratMasuk) }}">
                                #{{ $row->surat_masuk_id }} - {{ $row->suratMasuk->perihal }}
                            </a>
                        @else
                            <span class="text-muted">
                                #{{ $row->surat_masuk_id }} - (surat tidak ditemukan)
                            </span>
                        @endif
                    </td>
                    <td>{{ $row->dariUser?->name }}</td>
                    <td>{{ $row->keUser?->name }}</td>
                    <td>{{ $row->tanggal?->format('d-m-Y H:i') }}</td>
                    <td><span class="badge bg-secondary">{{ $row->status }}</span></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('disposisis.show', $row) }}">Lihat</a>
                        <a class="btn btn-sm btn-outline-warning" href="{{ route('disposisis.edit', $row) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('disposisis.destroy', $row) }}"
                              onsubmit="return confirm('Hapus disposisi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection
