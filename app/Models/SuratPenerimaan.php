<?php

namespace App\Models;

use App\Models\Cabang;
use App\Models\Peserta;
use App\Models\Perusahaan;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratPenerimaan extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasFormattedTimestamps;

    protected $table = 'surat_penerimaan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_perusahaan',
        'id_cabang',
        'nama',
        'jurusan',
        'pendidikan',
        'nomer_surat',
        'selesai_magang',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }

    public function surat()
    {
        return $this->belongsTo(Surat::class);
    }
}
