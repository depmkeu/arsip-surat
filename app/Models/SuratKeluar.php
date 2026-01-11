<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratKeluar extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nomor_agenda','nomor_surat','tanggal_surat',
        'tujuan_surat','perihal','status',
        'kategori_id','isi_ringkas','created_by'
    ];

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
        return $this->hasMany(AgendaKegiatan::class, 'surat_keluar_id');
    }

    public function lampirans()
    {
        return $this->morphMany(Lampiran::class, 'lampiranable');
    }
}