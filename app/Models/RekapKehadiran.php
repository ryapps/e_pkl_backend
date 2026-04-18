<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\SoftDeletes;

class RekapKehadiran extends Model
{

    use HasUuids, HasFormattedTimestamps, SoftDeletes;

    protected $table = 'rekap_kehadiran';
    public $timestamps = true;
    protected $guarded = ['id'];
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id_peserta',
        'total_terlambat',
        'total_hadir',
        'total_izin',
        'total_alpha',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }
}
