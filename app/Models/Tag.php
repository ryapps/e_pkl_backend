<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use SoftDeletes,HasUuids, HasFactory;
    protected $table = 'tags';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'description'
        ];

    public function postingan()
    {
        return $this->belongsToMany(
            Postingan::class,
            'postingan_tag',
            'id_tag',
            'id_postingan'
        );
    }
}