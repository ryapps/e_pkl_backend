<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kehadiran extends Model
{

    use HasUuids, HasFormattedTimestamps, SoftDeletes;

    protected $table = 'kehadiran';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $fillable = [
        'id_peserta',
        'id_absensi',
        'id_sesi',
        'tanggal',
        'metode',
        'status_kehadiran',
        'jam_masuk',
        'jam_pulang',
        'jam_istirahat',
        'jam_kembali',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }

    public function absensi()
    {
        return $this->belongsTo(Absensi::class, 'id_absensi', 'id');
    }

    public function sesi()
    {
        return $this->belongsTo(Sesi::class, 'id_sesi', 'id');
    }
}