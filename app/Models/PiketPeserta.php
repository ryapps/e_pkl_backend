<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PiketPeserta extends Pivot
{
    use HasUuids, SoftDeletes;
    
    protected $table = 'piket_peserta';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    // protected static function booted()
    // {
    //     static::creating(function ($pivot) {
    //         if (!$pivot->id) {
    //             $pivot->id = (string) Str::uuid();
    //         }
    //     });
    // }
}