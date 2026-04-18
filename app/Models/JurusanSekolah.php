<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JurusanSekolah extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    // Karena ini adalah tabel pivot, kita tidak perlu mendefinisikan primary key
    // Secara default Laravel akan menggunakan composite key yang ada di tabel pivot

    protected $table = 'jurusan_sekolah';

    // Kolom-kolom yang diizinkan untuk diisi (optional)
    protected $fillable = [
        'id_jurusan',
        'id_sekolah',
    ];

    public $timestamps = false; // Jika tabel tidak memiliki kolom timestamps
}
