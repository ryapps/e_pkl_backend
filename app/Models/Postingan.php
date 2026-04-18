<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Traits\HasFormattedTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postingan extends Model
{
    use HasUuids, HasFormattedTimestamps, SoftDeletes;
    protected $table = 'postingans';

    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['judul', 'slug', 'konten','foto', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'postingan_tag',      // nama tabel pivot kamu
            'id_postingan',        // foreign key postingan di pivot
            'id_tag'               // foreign key tag di pivot
        );
    }

    public function foto()
    {
        return $this->hasOne(Foto::class, 'id_referensi')
            ->where('context', 'postingan');
    }
}
