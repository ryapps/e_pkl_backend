<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminPerusahaan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'admin_perusahaan';
    protected $keyType = 'string';
    public $incrementing = false;

    // kolom apa aja yang boleh diisi
    protected $fillable = [
        'id',
        'id_perusahaan',
        // 'id_divisi',
        'id_user',
        'deskripsi',
    ];

    // relasi ke model perusahaan, divisi, user, dan foto
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi', 'id');
    }
}
