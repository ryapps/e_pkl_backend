<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sekolah extends Model
{
    /** @use HasFactory<\Database\Factories\SekolahFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'sekolah';

    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'jenis_institusi',
        'website',
        'id_perusahaan'
    ];

    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    public function jurusan()
    {
        return $this->belongsToMany(Jurusan::class, 'jurusan_sekolah', 'id_sekolah', 'id_jurusan');
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi')->where('context', 'sekolah');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}
