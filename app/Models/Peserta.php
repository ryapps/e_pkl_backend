<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\Magang;
use App\Models\Route;
use App\Models\Kategori;


class Peserta extends Model
{
    /** @use HasFactory<\Database\Factories\PesertaFactory> */
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $table = 'peserta';

    protected $fillable = [
        'id',
        'id_user',
        'id_mentor',
        'id_divisi',
        'id_cabang',
        'id_perusahaan',
        'jurusan',
        'sekolah',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'nomor',
        'nama',
        'asal_sekolah',
        'description',
        // 'project',
        'progress',
    ];

    public $timestamps = true;

    // trigger eager load tiap query relasi ke foto
    protected $with = ['foto'];

    // Biar ga Call to a member function format() on string hehe
    protected $casts = [
        'tanggal_lahir' => 'datetime'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    public function magang()
    {
        return $this->hasMany(Magang::class, 'id_peserta', 'id');
    }
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_peserta');
    }
    public function izin()
    {
        return $this->hasMany(Izin::class, 'id_peserta');
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class, 'id_peserta');
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi')->where('context', 'peserta'); // ubah relasi menjadi banyak
    }

    public function piket()
    {
        return $this->belongsToMany(Piket::class, 'piket_peserta', 'id_peserta', 'id_piket');
    }

    public function presentasi()
    {
        return $this->hasMany(Presentasi::class, 'id_peserta');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'id_peserta');
    }

    public function rekapKehadiran()
    {
        return $this->hasMany(RekapKehadiran::class, 'id_peserta');
    }

    public function sesi()
    {
        return $this->belongsToMany(SesiPeserta::class, 'sesi_peserta', 'sesi_id', 'peserta_id');
    }

    public function route()
    {
        return $this->hasMany(Route::class, 'id_peserta');
    }

    public function revisi()
    {
        return $this->hasMany(Revisi::class, 'id_peserta');
    }
    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'peserta_id', 'id');
    }

   public function magangAktif()
{
    return $this->hasOne(Magang::class, 'id_peserta', 'id')
        ->where('status', 'diterima')
        ->latestOfMany();
}



    //     public function magangAktif()
    // {
    //     return $this->hasOne(Magang::class, 'id_peserta')->where('status', 'diterima')->withDefault();
    // }


    public function getStatusMagangAttribute()
    {
        // Status magang: aktif/alumni
        if (!$this->magang) return 'aktif';

        $selesai = $this->magang->selesai;
        if (!$selesai || $selesai === '0000-00-00') {
            return 'aktif';
        }

        return (strtotime($selesai) > time()) ? 'aktif' : 'alumni';
    }

    //tanggal selesai magang
    public function getSelesaiMagangAttribute()
    {
        if (!$this->relationLoaded('magang') || !$this->magang) return null;
        return $this->magang->selesai;
    }

    // // nama divisi
    // public function getDivisiAttribute()
    // {
    //     if
    //     (
    //         !$this->relationLoaded('magang') ||
    //         !$this->magang || !$this->magang->lowongan ||   // DI nonaktifkan karena mengganggu relasi pemanggilan nama divisi di detailprofilepeserta
    //         !$this->magang->lowongan->divisi
    //     ) return null;
    //     return $this->magang->lowongan->divisi->nama;
    // }


    // relasi ke sekolah
    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id');
    }
    // relasi ke cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id');
    }
    public function rfid()
    {
        return $this->hasOne(Rfid::class, 'id_peserta');
    }
    public function divisi() 
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');
    }


    // relasi ke project
    public function project()
    {
        return $this->hasMany(Project::class, 'id_peserta', 'id');
    }
    // public function mentor()
    // {
    //     return $this->hasOne(Mentor::class, 'id_divisi');
    // }
    public function kategori()
{
    return $this->belongsToMany(
        Kategori::class,     // model Laravel (Kategori) yang sudah ada $table = 'kategori_proyek'
        'route',             // tabel pivot/intermediate
        'id_peserta',        // FK di route → peserta
        'id_kategori_proyek',// FK di route → kategori
        'id',                // PK Peserta
        'id'                 // PK Kategori
    );
}

        public function magangTerbaru()
        {
            return $this->hasOne(Magang::class, 'id_peserta', 'id')
                ->OfMany('mulai', 'max');
        }
    // relasi ke surat peringatan cabang
    public function suratPeringatan()
    {
        return $this->hasMany(SuratPeringatan::class, 'id_peserta', 'id')->orderBy('created_at', 'desc');
    }
    // relasi ke perusahaan
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }

    public function mentor()
{
    return $this->belongsTo(Mentor::class, 'id_mentor', 'id');
}

}
