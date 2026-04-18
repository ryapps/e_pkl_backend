<?php

namespace App\Models;

use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
// use function Symfony\Component\Clock\now;

class Perusahaan extends Model
{
    /** @use HasFactory<\Database\Factories\PerusahaanFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'perusahaan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'is_active' => 'boolean'
    ];

    protected $fillable = [
        'id_user',
        'nama_penanggung_jawab',
        'nomor_penanggung_jawab',
        'jabatan_penanggung_jawab',
        'email_penanggung_jawab',
        'tanggal_berdiri',
        'deskripsi',
        'alamat',
        'nama',
        'telepon',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
        'website',
        'legalitas_perusahaan',
        'npwp_perusahaan',
        'profil_background',
        'is_premium',
        'is_active',
        'cabang_limit',
        'created_at',
        'updated_at'

    ];

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    public function cabang()
    {
        return $this->hasMany(Cabang::class, 'id_perusahaan', 'id');
    }

    public function mitra()
    {
        return $this->hasMany(Sekolah::class, 'id_perusahaan', 'id');
    }

    public function divisi()
    {
        return $this->hasMany(Divisi::class, 'id_perusahaan', 'id');
    }

    public function rekap()
    {
        return $this->hasOne(RekapPerusahaan::class, 'id_perusahaan', 'id');
    }

    // Tambahan untuk relasi peserta dan jurnal
    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_perusahaan', 'id');
    }

    public function jurnal()
    {
        return $this->hasManyThrough(
            Jurnal::class,
            Peserta::class,
            'id_perusahaan', // FK di tabel peserta
            'id_peserta',    // FK di tabel jurnal
            'id',            // PK di tabel perusahaan
            'id'             // PK di tabel peserta
        );
    }

    // Accessor
    public function getTotalCabangAttribute()
    {
        return $this->cabang()->count();
    }

    public function getTotalPesertaAttribute()
    {
        return $this->peserta()->count();
    }

    public function getPesertaAktifAttribute()
    {
        return $this->peserta()->where('status', 'aktif')->count();
    }

    public function getJurnalBulanIniAttribute()
    {
        return $this->jurnal()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    public function admin()
    {
        return $this->belongsTo(AdminPerusahaan::class, 'id_perusahaan', 'id');
    }
    public static function updatableFields(): array
    {
        return (new static)->getFillable();
    }

    public function adminPerusahaan()
    {
        return $this->hasOne(AdminPerusahaan::class, 'id_perusahaan', 'id');
    }
}