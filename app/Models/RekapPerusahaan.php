<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RekapPerusahaan extends Model
{
    use HasUuids, SoftDeletes;
    protected $table = 'rekap_perusahaan';
    protected $fillable = [
        'id_perusahaan',
        'total_cabang',
        'total_jurnal',
        'peserta'
    ];

    protected $casts = [
        'peserta' => 'array',
    ];
}
