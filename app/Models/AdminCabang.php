<?php

namespace App\Models;

use Carbon\Carbon;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminCabang extends Model
{
    /** @use HasFactory<\Database\Factories\AdminCabangFactory> */
    use HasFactory, HasUuids, SoftDeletes;
    use HasFormattedTimestamps;

    public $timestamps = true;
    protected $table = 'admin_cabang';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'id_cabang',
        'id_user',
        'nama',
        'nomor_hp',
        'avatar',
        'email',
        'password', 
        'description',
        'created_at',
        'updated_at'   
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
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id');
    }
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi_cabang', 'id');
    }
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi', 'id');
    }
}