<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Lampiran extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lampiranable_type',
        'lampiranable_id',
        'path_file',
        'nama_asli',
        'mime',
        'ukuran',
    ];

    public function lampiranable(): MorphTo
    {
        return $this->morphTo();
    }
}
