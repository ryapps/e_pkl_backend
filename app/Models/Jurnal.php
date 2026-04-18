<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurnal extends Model
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $table = 'jurnal';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_peserta',
        'id_perusahaan',
        "id_cabang",
        'judul',
        'bukti',
        'deskripsi',
        'tanggal',
    ];

    // Tambahan atribut status_jurnal
    protected $appends = ['status_jurnal'];

    /**
     * RELATION
     */
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id')->with('user');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function foto()
    {
        // Dari branch lama
        return $this->hasOne(Foto::class, 'id_referensi')
            ->where('context', 'jurnal');
    }

    /**
     * ACCESSOR: Default Judul
     */
    protected function judul(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (empty($value) ? 'Tidak Mengisi Jurnal' : $value),
        );
    }

    /**
     * ACCESSOR: Default Deskripsi
     */
    protected function deskripsi(): Attribute
    {
        return Attribute::make(
            get: fn($value) => (empty($value) ? 'Tidak Mengisi Jurnal' : $value),
        );
    }

    /**
     * ACCESSOR: Status Jurnal
     */
    public function getStatusJurnalAttribute()
    {
        $judul = trim((string) $this->getRawOriginal('judul'));
        $deskripsi = trim((string) $this->getRawOriginal('deskripsi'));

        return ($judul !== '' || $deskripsi !== '')
            ? 'Mengisi'
            : 'Tidak Mengisi';
    }
}
