@php
    $isEdit = isset($disposisi);
    $valStatus = old('status', $disposisi->status ?? 'baru');
@endphp

<div class="row g-3">

    {{-- SURAT MASUK --}}
    <div class="col-md-6">
        <label class="form-label required">Surat Masuk</label>
        <select name="surat_masuk_id" class="form-select" required>
            <option value="">- pilih -</option>
            @foreach($suratMasuks as $s)
                <option value="{{ $s->id }}"
                        @selected(old('surat_masuk_id', $disposisi->surat_masuk_id ?? '') == $s->id)>
                    #{{ $s->id }} - {{ $s->perihal }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- DARI USER --}}
    <div class="col-md-3">
        <label class="form-label required">Dari User</label>
        <select name="dari_user_id" class="form-select" required>
            <option value="">- pilih -</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}"
                        @selected(old('dari_user_id', $disposisi->dari_user_id ?? '') == $u->id)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- KE USER --}}
    <div class="col-md-3">
        <label class="form-label required">Ke User</label>
        <select name="ke_user_id" class="form-select" required>
            <option value="">- pilih -</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}"
                        @selected(old('ke_user_id', $disposisi->ke_user_id ?? '') == $u->id)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- TANGGAL DISPOSISI --}}
    <div class="col-md-4">
        <label class="form-label required">Tanggal</label>
        <input type="datetime-local"
               name="tanggal"
               class="form-control"
               value="{{ old('tanggal', isset($disposisi) ? $disposisi->tanggal?->format('Y-m-d\TH:i') : '') }}"
               required>
    </div>

    {{-- STATUS --}}
    <div class="col-md-4">
        <label class="form-label required">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['baru','dibaca','diproses','selesai','ditolak'] as $s)
                <option value="{{ $s }}" @selected($valStatus === $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- CATATAN --}}
    <div class="col-12">
        <label class="form-label">Catatan</label>
        <textarea name="catatan"
                  class="form-control"
                  rows="4">{{ old('catatan', $disposisi->catatan ?? '') }}</textarea>
    </div>

</div>
