<?php
namespace App\Models;

use App\Models\Jam_Kantor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class RekapCabang extends Model
{
    use HasUuids, HasFactory, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_cabang',
        'total_peserta',
        'total_admin',
        'total_mentor',
        'total_divisi',
        'peserta_per_bulan',
        'rekap_jurnal_peserta',
        'absensi_12_bulan',
        'peserta_per_divisi',
        'mentor_per_divisi',
        'pendaftar_per_bulan'
    ];

    protected $casts = [
        'peserta_per_divisi' => 'array',
        'mentor_per_divisi' => 'array',     
        'pendaftar_per_bulan' => 'array',
    ];
    
    // Relasi Jam Kantor
    public function jamkantor()
    {
        return $this->hasMany(JamKantor::class, 'id_cabang', 'id_cabang');
    }
}
