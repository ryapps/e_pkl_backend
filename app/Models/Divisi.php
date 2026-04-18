<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Divisi extends Model
{
    use HasUuids, HasFactory, SoftDeletes;

    protected $table = 'divisi';

    protected $fillable = [
        'nama',
        'id_cabang',
        'id_perusahaan',
        'catatan',
        'ketentuan_divisi',
        'id_kategori',
        'foto_cover',
        'tgl',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id');
    }

    public function mentor()
    {
        return $this->hasMany(Mentor::class, 'id_divisi');
    }

    public function kategori()
    {
        return $this->belongsToMany(Kategori::class, 'divisi_kategori', 'id_divisi', 'id_kategori')
            ->using(DivisiKategori::class)
            ->withPivot(['id', 'urutan']);
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id'); 
    }
}
