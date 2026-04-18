<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cabang extends Model
{
    /** @use HasFactory<\Database\Factories\CabangFactory> */
    use HasFactory, HasUuids, HasFormattedTimestamps, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'cabang';
    protected $primaryKey = 'id';

    protected $casts = [
        'is_active' => 'boolean'
    ];

    protected $fillable = [
        'id',
        'id_perusahaan',
        'id_user',
        'nama',
        'bidang_usaha',
        'provinsi',
        'kota',
        'alamat',
        'created_at'
    ];

    public function adminCabang()
    {
        return $this->hasMany(AdminCabang::class, 'id_cabang', 'id');
    }
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }
    public function divisi()
    {
        return $this->hasMany(Divisi::class, 'id_cabang', 'id');
    }
    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi', 'id')->where('context', 'cabang');
    }

    public function cabangAktif()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang_aktif', 'id');
    }

    public function jamKantor()
    {
        return $this->hasMany(JamKantor::class, 'id_cabang');
    }

    public function mentors()
    {
        return $this->hasMany(Mentor::class, 'id_cabang', 'id');
    }

    public function getTotalPesertaAttribute()
    {
        return $this->peserta()->count();
    }

    public function rekapCabang()
    {
        return $this->hasMany(RekapCabang::class, 'id_cabang', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

        public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_cabang', 'id');
    }
}