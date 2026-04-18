<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'kategori_proyek';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'nama', 'created_at', 'updated_at'];

    public $timestamps = false;

    //protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         if (!$model->id) {
    //             $model->id = (string) Str::uuid();
    //         }
    //     });
    // }

    public function divisi()
    {
        return $this->belongsToMany(Divisi::class, 'divisi_kategori', 'id_kategori', 'id_divisi')
            ->using(DivisiKategori::class)
            ->withPivot(['id', 'urutan']);
    }
}
