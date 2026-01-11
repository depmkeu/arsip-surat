@php
    $isEdit = isset($surat_keluar);
@endphp

{{-- ICON INFO (khusus kategori surat keluar) --}}
<style>
.info-icon{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:18px;
    height:18px;
    border-radius:50%;
    border:2.5px solid #495057;
    font-size:12px;
    font-weight:700;
    font-family:Arial, sans-serif;
    color:#495057;
    cursor:pointer;
    transition:.15s ease-in-out;
}
.info-icon:hover{
    color:#0d6efd;
    border-color:#0d6efd;
    background:rgba(13,110,253,.12);
}
</style>

<div class="row g-3">

    {{-- NOMOR AGENDA --}}
    <div class="col-md-4">
        <label class="form-label required">Nomor Agenda</label>
        <input type="text"
               name="nomor_agenda"
               class="form-control"
               value="{{ old('nomor_agenda', $surat_keluar->nomor_agenda ?? '') }}"
               required>
    </div>

    {{-- NOMOR SURAT --}}
    <div class="col-md-8">
        <label class="form-label required">Nomor Surat</label>
        <input type="text"
               name="nomor_surat"
               class="form-control"
               value="{{ old('nomor_surat', $surat_keluar->nomor_surat ?? '') }}"
               required>
    </div>

    {{-- TANGGAL SURAT --}}
    <div class="col-md-4">
        <label class="form-label required">Tanggal Surat</label>
        <input type="date"
               name="tanggal_surat"
               class="form-control"
               value="{{ old('tanggal_surat', isset($surat_keluar) ? \Illuminate\Support\Carbon::parse($surat_keluar->tanggal_surat)->format('Y-m-d') : '') }}"
               required>
    </div>

    {{-- TUJUAN SURAT --}}
    <div class="col-md-8">
        <label class="form-label required">Tujuan Surat</label>
        <input type="text"
               name="tujuan_surat"
               class="form-control"
               value="{{ old('tujuan_surat', $surat_keluar->tujuan_surat ?? '') }}"
               required>
    </div>

    {{-- PERIHAL --}}
    <div class="col-md-8">
        <label class="form-label required">Perihal</label>
        <input type="text"
               name="perihal"
               class="form-control"
               value="{{ old('perihal', $surat_keluar->perihal ?? '') }}"
               required>
    </div>

    {{-- STATUS --}}
    <div class="col-md-4">
        <label class="form-label required">Status</label>
        <select name="status" class="form-select" required>
            @php $val = old('status', $surat_keluar->status ?? 'draf'); @endphp
            @foreach(['draf','final','terkirim','dibatalkan'] as $s)
                <option value="{{ $s }}" @selected($val === $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- KATEGORI SURAT --}}
    <div class="col-md-6">
        <label class="form-label required d-flex align-items-center gap-2">
            Kategori
            <span id="toggle-kategori-info"
                  class="info-icon"
                  title="Lihat keterangan kategori">i</span>
        </label>

        <select name="kategori_id"
                id="kategori_id"
                class="form-select"
                required>
            <option value="">- pilih -</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}"
                        data-deskripsi="{{ $k->deskripsi }}"
                        @selected(old('kategori_id', $surat_keluar->kategori_id ?? '') == $k->id)>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>

        <div id="kategori-deskripsi"
             class="alert alert-info mt-2 py-2 px-3"
             style="display:none;font-size:0.875rem;"></div>
    </div>

    {{-- ISI RINGKAS --}}
    <div class="col-12">
        <label class="form-label">Isi Ringkas</label>
        <textarea name="isi_ringkas"
                  class="form-control"
                  rows="4">{{ old('isi_ringkas', $surat_keluar->isi_ringkas ?? '') }}</textarea>
    </div>

    {{-- LAMPIRAN --}}
    <div class="col-12">
        <label class="form-label">Lampiran (opsional)</label>
        <input type="file"
               name="lampirans[]"
               class="form-control"
               multiple
               accept="application/pdf,image/*">
        <div class="form-text">Boleh lebih dari 1 file, max 5MB per file.</div>
    </div>

</div>

@push('scripts')
<script>
(function(){
    const toggle = document.getElementById('toggle-kategori-info');
    const select = document.getElementById('kategori_id');
    const box = document.getElementById('kategori-deskripsi');

    if(!toggle || !select || !box) return;

    function getDesc(){
        const opt = select.options[select.selectedIndex];
        return opt?.getAttribute('data-deskripsi')
          || 'Pilih kategori surat untuk melihat keterangannya.';
    }

    toggle.addEventListener('click', function(){
        box.innerText = getDesc();
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
    });

    select.addEventListener('change', function(){
        if(box.style.display !== 'none'){
            box.innerText = getDesc();
        }
    });
})();
</script>
@endpush
