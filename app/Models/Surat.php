<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surat extends Model
{
    /** @use HasFactory<\Database\Factories\SuratFactory> */
    use HasFactory, HasUuids, SoftDeletes;
    use HasFormattedTimestamps;

    protected $table = 'surat';

    protected $fillable = [
        'id_peserta',
        'id_cabang',
        'keterangan_surat',
        'no_surat',
        'alasan',
        'jenis',
        'file_path',
        'created_at',
        'updated_at',
    ];

    // relasi ke peserta magang
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }

    // relasi ke admin cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)
            ->locale('id')
            ->translatedFormat('d F Y H:i');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)
            ->locale('id')
            ->translatedFormat('d F Y H:i');
    }

    public function penerimaan()
    {
        return $this->hasOne(SuratPenerimaan::class, 'id_peserta', 'id_peserta');
    }

    public function peringatan()
    {
        return $this->hasOne(SuratPeringatan::class,'id_peserta','id_peserta');
    }
}
