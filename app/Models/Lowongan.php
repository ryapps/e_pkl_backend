<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lowongan extends Model
{
    /** @use HasFactory<\Database\Factories\LowonganFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'lowongan';
    public $timestamps = true;
    protected $guarded = ['id'];
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id_cabang',
        'id_perusahaan',
        'id_divisi',
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'max_kuota',
        'requirement',
        'jobdesc',
        'status',
        'status_magang'
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');
    }
}
