<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DivisiCabang extends Model
{
    use HasUuids, SoftDeletes;
    
    protected $keyType = 'string';
    public $incrementing = false;
    protected $table = 'divisi';

    protected $fillable = [
        'nama',
        'catatan',
        'ketentuan_divsi',
        'tgl',
        'id_cabang',
        'kategori_proyek',
        'foto_cover',
    ];

    protected $casts = [
        'kategori_proyek' => 'array',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function mentor()
    {
        return $this->hasMany(Mentor::class, 'id_divisi', 'id');
    }
}
