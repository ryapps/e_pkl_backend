<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaMagang extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $table = 'peserta_magang';
    
    protected $fillable = [
        'id',
        'nama',
        'email',
        'divisi_id',
        'mentor_id',
        'cabang_id',
        'tanggal_mulai',
        'tanggal_selesai'
    ];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
    
    // Relationship
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }
    
    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id');
    }
    
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'peserta_id', 'id');
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'prestasi_id');
    }
}