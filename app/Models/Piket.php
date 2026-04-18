<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Piket extends Model
{
    /** @use HasFactory<\Database\Factories\PiketFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'piket';

    protected $fillable = [
        'shift',
        'hari',
        'id_cabang',
        'id_perusahaan',
    ];

    public function peserta()
    {
        return $this->belongsToMany(Peserta::class, 'piket_peserta', 'id_piket', 'id_peserta')
            ->using(PiketPeserta::class)->withTimestamps();
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }
}