<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sesi extends Model
{
    use SoftDeletes, HasFactory, HasUuids;

    protected $table = 'sesi';
    protected $keyTipe = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_cabang',
        'id_perusahaan',
        'nama',
        'foto',
        'kuota_peserta',
    ];

    public function peserta()
    {
        return $this->belongsToMany(Peserta::class, 'sesi_peserta', 'sesi_id', 'peserta_id');
    }

    public function sesiPeserta()
    {
        return $this->hasMany(SesiPeserta::class, 'sesi_id');
    }
}
