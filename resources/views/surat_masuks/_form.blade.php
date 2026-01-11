@php
  $u = auth()->user();
  $isMahasiswa = $u?->isMahasiswa(); // true: mahasiswa, false: admin/staff/pimpinan
@endphp

{{-- =========================
  NOTE:
  - Jangan taruh @csrf di _form (partial)
  - @csrf taruh di create/edit masing-masing
========================= --}}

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
      user-select:none;
  }
  .info-icon:hover{
      color:#0d6efd;
      border-color:#0d6efd;
      background:rgba(13,110,253,.12);
  }
</style>

<div class="row g-3">

  {{-- =========================================================
    MAHASISWA: FORM PENGAJUAN SURAT
    - kategori_id (wajib)
    - perihal (wajib)
    - tujuan_surat (wajib)
    - tanggal_dibutuhkan (opsional)
    - isi_ringkas (opsional)
    - lampiran (opsional)
  ========================================================= --}}
  @if($isMahasiswa)

    <div class="col-md-6">
      <label class="form-label d-flex align-items-center gap-2">
        Kategori <span class="text-danger">*</span>
        <span class="info-icon js-toggle-kategori" title="Lihat keterangan kategori">i</span>
      </label>

      <select class="form-select js-kategori-select" name="kategori_id" required>
        <option value="">- pilih -</option>
        @foreach($kategoris as $k)
          <option value="{{ $k->id }}"
                  data-deskripsi="{{ $k->deskripsi }}"
                  @selected(old('kategori_id', $item->kategori_id ?? '') == $k->id)>
            {{ $k->nama_kategori }}
          </option>
        @endforeach
      </select>

      <div class="alert alert-info mt-2 py-2 px-3 js-kategori-desc"
           style="display:none;font-size:0.875rem;"></div>
    </div>

    <div class="col-md-6">
      <label class="form-label">Perihal <span class="text-danger">*</span></label>
      <input class="form-control"
             name="perihal"
             placeholder="Contoh: Permohonan surat pengantar magang"
             value="{{ old('perihal', $item->perihal ?? '') }}"
             required>
    </div>

    <div class="col-md-8">
      <label class="form-label">Tujuan / Pihak yang dituju <span class="text-danger">*</span></label>
      <input class="form-control"
             name="tujuan_surat"
             placeholder="Contoh: Bagian Akademik FT / Dekan FT / Instansi luar"
             value="{{ old('tujuan_surat', $item->tujuan_surat ?? '') }}"
             required>
      <div class="form-text">Wajib untuk pengajuan mahasiswa.</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Tanggal dibutuhkan</label>
      <input type="date"
             class="form-control"
             name="tanggal_dibutuhkan"
             value="{{ old('tanggal_dibutuhkan', $item->tanggal_dibutuhkan ?? '') }}">
      <div class="form-text">Opsional, membantu staff memprioritaskan.</div>
    </div>

    <div class="col-12">
      <label class="form-label">Isi Ringkas</label>
      <textarea class="form-control"
                name="isi_ringkas"
                rows="5"
                placeholder="Tulis detail kebutuhan: untuk apa suratnya, periode, data pendukung, dll.">{{ old('isi_ringkas', $item->isi_ringkas ?? '') }}</textarea>
    </div>

    <div class="col-12">
      <label class="form-label">Lampiran (opsional)</label>
      <input type="file"
             class="form-control"
             name="lampiran[]"
             multiple
             accept=".pdf,.jpg,.jpeg,.png">
    </div>

  {{-- =========================================================
    ADMIN/STAFF: FORM SURAT MASUK
    - nomor_agenda, nomor_surat_asal, tanggal_surat, tanggal_diterima, asal_surat, kategori_id, perihal (wajib)
    - tujuan_surat & tanggal_dibutuhkan: DIHILANGKAN dari form (sesuai logika kamu)
    - status_disposisi (wajib, nilai lowercase)
    - isi_ringkas (opsional)
    - lampiran (opsional)
  ========================================================= --}}
  @else

    <div class="col-md-4">
      <label class="form-label">Nomor Agenda <span class="text-danger">*</span></label>
      <input class="form-control"
             name="nomor_agenda"
             value="{{ old('nomor_agenda', $item->nomor_agenda ?? '') }}"
             required>
    </div>

    <div class="col-md-8">
      <label class="form-label">Nomor Surat Asal <span class="text-danger">*</span></label>
      <input class="form-control"
             name="nomor_surat_asal"
             value="{{ old('nomor_surat_asal', $item->nomor_surat_asal ?? '') }}"
             required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
      <input type="date"
             class="form-control"
             name="tanggal_surat"
             value="{{ old('tanggal_surat', $item->tanggal_surat ?? '') }}"
             required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Tanggal Diterima <span class="text-danger">*</span></label>
      <input type="date"
             class="form-control"
             name="tanggal_diterima"
             value="{{ old('tanggal_diterima', $item->tanggal_diterima ?? '') }}"
             required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Asal Surat <span class="text-danger">*</span></label>
      <input class="form-control"
             name="asal_surat"
             value="{{ old('asal_surat', $item->asal_surat ?? '') }}"
             required>
    </div>

    <div class="col-md-6">
      <label class="form-label d-flex align-items-center gap-2">
        Kategori <span class="text-danger">*</span>
        <span class="info-icon js-toggle-kategori" title="Lihat keterangan kategori">i</span>
      </label>

      <select class="form-select js-kategori-select" name="kategori_id" required>
        <option value="">- pilih -</option>
        @foreach($kategoris as $k)
          <option value="{{ $k->id }}"
                  data-deskripsi="{{ $k->deskripsi }}"
                  @selected(old('kategori_id', $item->kategori_id ?? '') == $k->id)>
            {{ $k->nama_kategori }}
          </option>
        @endforeach
      </select>

      <div class="alert alert-info mt-2 py-2 px-3 js-kategori-desc"
           style="display:none;font-size:0.875rem;"></div>
    </div>

    <div class="col-12">
      <label class="form-label">Perihal <span class="text-danger">*</span></label>
      <input class="form-control"
             name="perihal"
             value="{{ old('perihal', $item->perihal ?? '') }}"
             required>
    </div>

    <div class="col-12">
      <label class="form-label">Isi Ringkas</label>
      <textarea class="form-control"
                name="isi_ringkas"
                rows="4">{{ old('isi_ringkas', $item->isi_ringkas ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
      <label class="form-label">Status Disposisi <span class="text-danger">*</span></label>
      <select class="form-select" name="status_disposisi" required>
        @foreach(['baru','dibaca','diproses','selesai','ditolak'] as $s)
          <option value="{{ $s }}"
            @selected(old('status_disposisi', strtolower($item->status_disposisi ?? 'baru')) === $s)>
            {{ $s }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label">Lampiran (opsional)</label>
      <input type="file"
             class="form-control"
             name="lampiran[]"
             multiple
             accept=".pdf,.jpg,.jpeg,.png">
    </div>

  @endif
</div>

@push('scripts')
<script>
(function(){
  const toggle = document.querySelector('.js-toggle-kategori');
  const select = document.querySelector('.js-kategori-select');
  const box    = document.querySelector('.js-kategori-desc');

  if(!toggle || !select || !box) return;

  function getDesc(){
    const opt = select.options[select.selectedIndex];
    return opt?.getAttribute('data-deskripsi') || 'Pilih kategori surat untuk melihat keterangannya.';
  }

  toggle.addEventListener('click', function(){
    box.innerText = getDesc();
    box.style.display = (box.style.display === 'none' || !box.style.display) ? 'block' : 'none';
  });

  select.addEventListener('change', function(){
    if(box.style.display !== 'none' && box.style.display !== ''){
      box.innerText = getDesc();
    }
  });
})();
</script>
@endpush
