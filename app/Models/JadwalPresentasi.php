<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalPresentasi extends Model
{
    /** @use HasFactory<\Database\Factories\JadwalPresentasiFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'jadwal_presentasi';
    protected $keyType = 'string';     
    public $incrementing = false;       


    

    protected $fillable = [
        'id',
        'id_mentor',
        'judul',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'kuota',
        'tipe',
        'link_zoom',
        'lokasi',
        'status',
        'catatan',
    ];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'id_mentor');
    }
    public function presentasi()
    {
        return $this->hasMany(Presentasi::class, 'id_jadwal_presentasi');
    }
}
