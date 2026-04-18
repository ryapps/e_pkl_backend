<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;


class Absensi extends Model
{
    /** @use HasFactory<\Database\Factories\AbsensiFactory> */
    use HasFactory , HasUuids, SoftDeletes;

    protected $table = 'absensi';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = ['id'];
    protected $fillable = [
        'id_peserta',
        'id_sesi',
        'id_jam_kantor',
        'tanggal',
        'status',
        'jam_masuk_real',
        'jam_istirahat_real',
        'jam_kembali_real',
        'jam_pulang_real',
        'tipe_absensi',
        'status_masuk',
        'status_kembali',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'magang_id');
    }

    public function izin()
    {
        return $this->belongsTo(Izin::class, 'izin_id');
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }

    public function sesi()
    {
        return $this->belongsTo(Sesi::class, 'id_sesi');
    }

    public function jamKantor()
    {
        return $this->belongsTo(JamKantor::class, 'id_jam_kantor');
    }
}
