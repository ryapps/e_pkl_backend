<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurusan extends Model
{
    /** @use HasFactory<\Database\Factories\JurusanFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'jurusan';

    protected $fillable = ['nama'];

    public $incrementing = false; 
    protected $keyType = 'string';       
    public $timestamps = true;     

     
    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_jurusan', 'id');
    }
    public function sekolah()
    {
        return $this->belongsToMany(Sekolah::class, 'jurusan_sekolah', 'id_jurusan', 'id_sekolah');
    }

}
