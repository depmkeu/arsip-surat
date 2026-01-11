@extends('layouts.app')
@section('title', 'Tambah Kategori Surat')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Tambah Kategori Surat</div>
  <div class="card-body">
    <form method="POST" action="{{ route('kategori-surats.store') }}">
      @csrf
      @include('kategori_surats._form', ['item' => null])
    </form>
  </div>
</div>
@endsection
