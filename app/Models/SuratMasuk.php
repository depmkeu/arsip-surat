<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratMasuk extends Model
{
    use SoftDeletes;

    // protected $fillable = [
    //     'nomor_agenda','nomor_surat_asal','tanggal_pengajuan','tanggal_surat','tanggal_diterima',
    //     'asal_surat','perihal','kategori_id','isi_ringkas',
    //     'status_disposisi','created_by', 'tujuan_surat', 'tanggal_dibutuhkan'
    // ];

    public function kategori()
    {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agendaKegiatans()
    {
        return $this->hasMany(AgendaKegiatan::class, 'surat_masuk_id');
    }

    public function disposisis()
    {
        return $this->hasMany(Disposisi::class, 'surat_masuk_id');
    }

    public function lampirans()
    {
        return $this->morphMany(Lampiran::class, 'lampiranable');
    }
}
