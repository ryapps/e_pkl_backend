<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratPeringatan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'surat_peringatan';

   protected $fillable = [
        'id_peserta',
        'id_cabang',
        'id_perusahaan',
        'nomor_surat',
        'keterangan_sp',
        'isi_sp',
        'status_sp',
        'timestamp'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta','id');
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
