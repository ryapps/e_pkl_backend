<?php
// app/Models/Prestasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestasi extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'prestasi';
    
    protected $fillable = [
        'peserta_id',
        'juara',
        'nama_lomba',
        'kategori',
        'deskripsi',
        'tanggal_lomba',
        'penyelenggara',
        'tingkat',
        'sertifikat'
    ];

    protected $casts = [
        'tanggal_lomba' => 'date',
    ];

    // Relasi ke peserta magang
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id', 'id');
    }
    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang', 'id');
    }
}