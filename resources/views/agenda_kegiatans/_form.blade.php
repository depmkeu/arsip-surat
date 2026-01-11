@php
    $isEdit = isset($agenda_kegiatan);
    $valStatus = old('status', $agenda_kegiatan->status ?? 'direncanakan');
@endphp

{{-- ICON INFO --}}
<style>
.info-icon{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2.5px solid #495057;
    font-size: 12px;
    font-weight: 700;
    font-family: Arial, sans-serif;
    color: #495057;
    background: transparent;
    cursor: pointer;
    user-select: none;
    transition: all .15s ease-in-out;
}
.info-icon:hover{
    color: #0d6efd;
    border-color: #0d6efd;
    background: rgba(13,110,253,0.12);
}
</style>

<div class="row g-3">

    {{-- NAMA KEGIATAN --}}
    <div class="col-md-8">
        <label class="form-label required">Nama Kegiatan</label>
        <input type="text"
               name="nama_kegiatan"
               class="form-control"
               value="{{ old('nama_kegiatan', $agenda_kegiatan->nama_kegiatan ?? '') }}"
               required>
    </div>

    {{-- JENIS AGENDA --}}
    <div class="col-md-4">
        <label class="form-label required d-flex align-items-center gap-2">
            Jenis Agenda
            <span id="toggle-jenis-info"
                  class="info-icon"
                  title="Lihat keterangan jenis agenda">i</span>
        </label>

        <select name="jenis_agenda_id"
                id="jenis_agenda_id"
                class="form-select"
                required>
            <option value="">- pilih -</option>
            @foreach($jenisAgendas as $j)
                <option value="{{ $j->id }}"
                        data-deskripsi="{{ $j->deskripsi }}"
                        @selected(old('jenis_agenda_id', $agenda_kegiatan->jenis_agenda_id ?? '') == $j->id)>
                    {{ $j->nama_jenis }}
                </option>
            @endforeach
        </select>

        <div id="jenis-agenda-deskripsi"
             class="alert alert-info mt-2 py-2 px-3"
             style="display:none;font-size:0.875rem;"></div>
    </div>

    {{-- WAKTU MULAI --}}
    <div class="col-md-4">
        <label class="form-label required">Waktu Mulai</label>
        <input type="datetime-local"
               name="waktu_mulai"
               class="form-control"
               value="{{ old('waktu_mulai', isset($agenda_kegiatan) ? $agenda_kegiatan->waktu_mulai?->format('Y-m-d\TH:i') : '') }}"
               required>
    </div>

    {{-- WAKTU SELESAI (OPSIONAL) --}}
    <div class="col-md-4">
        <label class="form-label">Waktu Selesai</label>
        <input type="datetime-local"
               name="waktu_selesai"
               class="form-control"
               value="{{ old('waktu_selesai', isset($agenda_kegiatan) && $agenda_kegiatan->waktu_selesai ? $agenda_kegiatan->waktu_selesai->format('Y-m-d\TH:i') : '') }}">
    </div>

    {{-- STATUS --}}
    <div class="col-md-4">
        <label class="form-label required">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['direncanakan','berjalan','selesai','ditolak'] as $s)
                <option value="{{ $s }}" @selected($valStatus === $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- TEMPAT --}}
    <div class="col-md-6">
        <label class="form-label">Tempat</label>
        <input type="text"
               name="tempat"
               class="form-control"
               value="{{ old('tempat', $agenda_kegiatan->tempat ?? '') }}">
    </div>

    {{-- KETERANGAN --}}
    <div class="col-12">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan"
                  class="form-control"
                  rows="3">{{ old('keterangan', $agenda_kegiatan->keterangan ?? '') }}</textarea>
    </div>

    {{-- RELASI SURAT MASUK --}}
    <div class="col-md-6">
        <label class="form-label">Relasi Surat Masuk (opsional)</label>
        <select id="surat_masuk_id" name="surat_masuk_id" class="form-select">
            <option value="">- tidak ada -</option>
            @foreach($suratMasuks as $s)
                <option value="{{ $s->id }}"
                        @selected(old('surat_masuk_id', $agenda_kegiatan->surat_masuk_id ?? '') == $s->id)>
                    #{{ $s->id }} - {{ $s->perihal }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- RELASI SURAT KELUAR --}}
    <div class="col-md-6">
        <label class="form-label">Relasi Surat Keluar (opsional)</label>
        <select id="surat_keluar_id" name="surat_keluar_id" class="form-select">
            <option value="">- tidak ada -</option>
            @foreach($suratKeluars as $s)
                <option value="{{ $s->id }}"
                        @selected(old('surat_keluar_id', $agenda_kegiatan->surat_keluar_id ?? '') == $s->id)>
                    #{{ $s->id }} - {{ $s->perihal }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@push('scripts')
<script>
(function(){
    // ==============================
    // RELASI SURAT MASUK & KELUAR
    // ==============================
    const masuk = document.getElementById('surat_masuk_id');
    const keluar = document.getElementById('surat_keluar_id');

    function enforce(){
        if(masuk?.value){
            keluar.value = '';
            keluar.setAttribute('disabled','disabled');
        }else{
            keluar?.removeAttribute('disabled');
        }

        if(keluar?.value){
            masuk.value = '';
            masuk.setAttribute('disabled','disabled');
        }else{
            masuk?.removeAttribute('disabled');
        }
    }

    masuk?.addEventListener('change', enforce);
    keluar?.addEventListener('change', enforce);
    enforce();

    // ==============================
    // INFO JENIS AGENDA
    // ==============================
    const toggle = document.getElementById('toggle-jenis-info');
    const select = document.getElementById('jenis_agenda_id');
    const box = document.getElementById('jenis-agenda-deskripsi');

    if(!toggle || !select || !box) return;

    function getDesc(){
        const opt = select.options[select.selectedIndex];
        return opt?.getAttribute('data-deskripsi')
            || 'Pilih jenis agenda untuk melihat keterangannya.';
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
