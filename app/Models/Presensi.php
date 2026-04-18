<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presensi extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'presensi';
    protected $fillable = [
        'id_peserta',  // foreign key ke peserta_magang
        'tanggal',
        'status',
        'jam_masuk',
        'jam_keluar',

    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke peserta magang
    public function pesertaMagang()
    {
        return $this->belongsTo(PesertaMagang::class, 'id_peserta'); // harus sesuai db
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }
}