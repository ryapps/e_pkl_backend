<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Rfid extends Model
{
    /** @use HasFactory<\Database\Factories\RfidFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $table = 'rfid';

    protected $fillable = [
        'id_peserta',
        'rfid_code',
    ];

    public $timestamps = true;

    // generate UUID for primary key
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // Relasi ke peserta
    public function peserta_magang()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }

    // Relasi ke magang
    public function magang()
    {
        return $this->hasOne(Magang::class, 'id_peserta', 'id_peserta');
    }
}
