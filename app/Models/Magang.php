<?php

namespace App\Models;

use App\Models\Mentor;
use App\Models\Peserta;
use Illuminate\Support\Str;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Magang extends Model
{
    use HasFactory, HasUuids, HasFormattedTimestamps, SoftDeletes;

    protected $table = 'magang';
    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $keyType = 'string';  
    public $incrementing = false;  

    protected $fillable = [
        'id_peserta',
        'id_lowongan',
        'mulai',
        'selesai',
        'status', 
        'status_magang'
    ];

    // Biar ga Call to a member function format() on string hehe
    // protected $casts = [
    //     'mulai' => 'datetime',
    //     'selesai' => 'datetime',
    // ];

    // protected static function booted()
    // {
    //     static::creating(function ($model) {
    //         if (!$model->id) {
    //             $model->id = (string) Str::uuid();
    //         }
    //     });
    // }

    //  public function getDivisiAttribute()
    // {
    //     return $this->magangAktif?->lowongan?->divisi->nama ?? '–';
    // }
    
    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan', 'id')->withDefault();
    }

    public function peserta()
{
    return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
}

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'id_mentor');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id')->withDefault();
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi')->where('context', 'magang');
    }

    public function rekapKehadiran()
    {
        return $this->hasOne(RekapKehadiran::class, 'id_peserta');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang');
    }
}
