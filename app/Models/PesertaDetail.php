<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaDetail extends Model
{
    use HasFactory;

    protected $table = 'peserta';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_user',
        'jurusan',
        'sekolah',
        'nomor_identitas',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat'
    ];

    public $timestamps = false;

    // RELASI (sesuaikan jika perlu)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_peserta');
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class, 'id_peserta');
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi')->where('context', 'peserta');
    }

    public function magangAktif()
    {
        return $this->hasOne(Magang::class, 'id_peserta')->where('status', 'diterima');
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_user', 'id_user');
    }

    public function revisi()
    {
        return $this->hasMany(Revisi::class, 'id_peserta', 'id');
    }
    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'id_mentor', 'id');
    }
}
