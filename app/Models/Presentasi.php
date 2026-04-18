<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Presentasi extends Model
{
    /** @use HasFactory<\Database\Factories\PresentasiFactory> */
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'presentasi';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'id_peserta',
        'id_jadwal_presentasi',
        'status',
        'projek',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalPresentasi::class, 'id_jadwal_presentasi');
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }
}