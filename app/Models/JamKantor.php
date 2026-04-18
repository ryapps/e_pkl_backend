<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JamKantor extends Model
{
    /** @use HasFactory<\Database\Factories\JamKantorFactory> */
    use HasFactory;
    use HasUuids;
    use HasFormattedTimestamps;
    use SoftDeletes;

    protected $table = 'jam_kantor';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'id_sesi',
        'hari',
        'masuk',
        'istirahat',
        'kembali',
        'pulang',
        'status',
    ];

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

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function perusahaan()
    {
        return $this->hasMany(Perusahaan::class, 'id_perusahaan');
    }
}