<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mentor extends Model
{
    use HasUuids, HasFactory, SoftDeletes;

    protected $table = 'mentor';
    public $timestamps = true;
    protected $fillable = [
        'id_divisi', 
        'deskripsi',
        'id_cabang',
        'id_user',
        'id_perusahaan'
    ];
    
    public function user()
    {

        return $this->belongsTo(User::class, 'id_user', 'id');

    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id');

    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class,'id_cabang', 'id');
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_referensi', 'id');
    }

}
