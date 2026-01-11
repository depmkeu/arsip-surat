@extends('layouts.app')
@section('title', 'Tambah Jenis Agenda')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Tambah Jenis Agenda</div>
  <div class="card-body">
    <form method="POST" action="{{ route('jenis-agendas.store') }}">
      @csrf
      @include('jenis_agendas._form', ['item' => null])
    </form>
  </div>
</div>
@endsection
