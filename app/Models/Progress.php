<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Progress extends Model
{
    /** @use HasFactory<\Database\Factories\ProgressFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'progress';
    public $timestamps = false;
    protected $fillable = [
        'id_revisi',
        'deskripsi',
        'status'
    ];

    public function revisi()
    {
        return $this->belongsTo(Revisi::class, 'id_revisi');
    }

}
