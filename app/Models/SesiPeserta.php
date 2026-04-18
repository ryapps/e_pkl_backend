<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiPeserta extends Model
{
    use HasFactory;

    protected $table = 'sesi_peserta';

    protected $fillable = [
        'sesi_id',
        'peserta_id',
        'magang_id'
    ];


    public function sesi()
    {
        return $this->belongsTo(Sesi::class);
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }

    public function magang()
    {
        return $this->belongsTo(Magang::class);
    }
}
