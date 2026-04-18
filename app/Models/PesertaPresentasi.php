<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PesertaPresentasi extends Model
{
    /** @use HasFactory<\Database\Factories\PesertaPresentasiFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'presentasi';
    protected $fillable = [
        'id',
        'id_jadwal_presentasi',
        'id_peserta',
        'status',
    ];
    
    public function jadwal_presentasi()
    {
        return $this->belongsTo(JadwalPresentasi::class, 'id_jadwal_presentasi');
    }
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }
}
