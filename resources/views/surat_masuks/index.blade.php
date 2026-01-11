@extends('layouts.app')
@section('title', auth()->user()?->isMahasiswa() ? 'Pengajuan Surat' : 'Surat Masuk')

@section('content')
@php
  $isMahasiswa = auth()->user()?->isMahasiswa();

  // mapping STATUS -> CLASS saja (tanpa label biar tidak mengubah enum)
  $statusClass = [
    'baru'     => 'badge-baru',
    'dibaca'   => 'badge-dibaca',
    'diproses' => 'badge-diproses',
    'selesai'  => 'badge-selesai',
    'ditolak'  => 'badge-ditolak',
  ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">{{ $isMahasiswa ? 'Pengajuan Surat' : 'Surat Masuk' }}</h3>

  <a class="btn btn-primary" href="{{ route('surat-masuks.create') }}">
    + {{ $isMahasiswa ? 'Ajukan Surat' : 'Tambah' }}
  </a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0 align-middle">
      <thead class="table-dark">
        <tr>
          <th style="width:60px">#</th>

          @if(!$isMahasiswa)
            <th>No Agenda</th>
            <th>Asal</th>
            <th>Perihal</th>
            <th>Tgl Diterima</th>
          @else
            <th>Kategori</th>
            <th>Perihal</th>
            <th>Tgl Pengajuan</th>
          @endif

          <th>Status</th>
          <th style="width:190px">Aksi</th>
        </tr>
      </thead>

      <tbody>
      @forelse($data as $row)
        @php
          // pastikan status buat class & tampilan tetap lowercase
          $st = strtolower($row->status_disposisi ?? 'baru');
          $cls = $statusClass[$st] ?? 'badge-dibaca'; // fallback aman
        @endphp

        <tr>
          <td>{{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}</td>

          @if(!$isMahasiswa)
            <td class="fw-semibold">{{ $row->nomor_agenda }}</td>
            <td>{{ $row->asal_surat }}</td>
            <td class="fw-semibold">{{ $row->perihal }}</td>
            <td>{{ $row->tanggal_diterima ? \Illuminate\Support\Carbon::parse($row->tanggal_diterima)->format('d-m-Y') : '-' }}</td>
          @else
            <td>{{ $row->kategori?->nama_kategori ?? '-' }}</td>
            <td class="fw-semibold">{{ $row->perihal }}</td>
            <td>{{ $row->tanggal_pengajuan ? \Illuminate\Support\Carbon::parse($row->tanggal_pengajuan)->format('d-m-Y') : $row->created_at?->format('d-m-Y H:i') }}</td>
          @endif

          <td>
            {{-- tampilannya sekarang FIX: "diproses" (lowercase) --}}
            <span class="badge-status {{ $cls }}">{{ $st }}</span>
          </td>

          <td>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-masuks.show', $row) }}">Lihat</a>

            @if(!$isMahasiswa || ($isMahasiswa && $st === 'baru'))
              <a class="btn btn-sm btn-outline-warning" href="{{ route('surat-masuks.edit', $row) }}">Edit</a>
            @endif

            <form class="d-inline" method="POST" action="{{ route('surat-masuks.destroy', $row) }}"
                  onsubmit="return confirm('Hapus data ini?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Belum ada data.</td>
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
