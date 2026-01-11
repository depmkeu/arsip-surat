@extends('layouts.app')
@section('title', 'Edit Jenis Agenda')

@section('content')
<div class="card">
  <div class="card-header fw-semibold">Edit Jenis Agenda</div>
  <div class="card-body">
    <form method="POST" action="{{ route('jenis-agendas.update', $jenis_agenda) }}">
      @csrf
      @method('PUT')
      @include('jenis_agendas._form', ['item' => $jenis_agenda])
    </form>
  </div>
</div>
@endsection
