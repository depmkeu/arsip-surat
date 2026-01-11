@php
  $isEdit = isset($item) && $item;
@endphp

<div class="mb-3">
  <label class="form-label">Nama Jenis <span class="text-danger">*</span></label>
  <input type="text"
         name="nama_jenis"
         class="form-control @error('nama_jenis') is-invalid @enderror"
         value="{{ old('nama_jenis', $item->nama_jenis ?? '') }}"
         maxlength="100"
         required>
  @error('nama_jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label class="form-label">Deskripsi</label>
  <textarea name="deskripsi"
            class="form-control @error('deskripsi') is-invalid @enderror"
            rows="4">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
  @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
  <button class="btn btn-primary" type="submit">
    {{ $isEdit ? 'Perbarui' : 'Simpan' }}
  </button>
  <a href="{{ route('jenis-agendas.index') }}" class="btn btn-secondary">Kembali</a>
</div>
