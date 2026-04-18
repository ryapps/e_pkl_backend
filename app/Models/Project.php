<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'project';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id_peserta',
        'id_cabang',
        'id_kategori_proyek',
        'nama',
        'status',
        'deskripsi',
        'mulai',
        'selesai',
        'deskripsi'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id');
    }

    public function kategoriProyek()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori_proyek', 'id');
    }
}
