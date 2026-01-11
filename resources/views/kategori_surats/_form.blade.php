@php
  // $item boleh null (create) atau model (edit)
  $isEdit = isset($item) && $item;
@endphp

<div class="mb-3">
  <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
  <input type="text"
         name="nama_kategori"
         class="form-control @error('nama_kategori') is-invalid @enderror"
         value="{{ old('nama_kategori', $item->nama_kategori ?? '') }}"
         maxlength="100"
         required>
  @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
  <a href="{{ route('kategori-surats.index') }}" class="btn btn-secondary">Kembali</a>
</div>
