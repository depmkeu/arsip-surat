@extends('layouts.app')
@section('title', 'Edit Kategori Surat')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Edit Kategori Surat</div>
  <div class="card-body">
    <form method="POST" action="{{ route('kategori-surats.update', $kategori_surat) }}">
      @csrf
      @method('PUT')
      @include('kategori_surats._form', ['item' => $kategori_surat])
    </form>
  </div>
</div>
@endsection
