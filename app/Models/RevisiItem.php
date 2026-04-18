<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisiItem extends Model
{
    use HasFactory;

    protected $table = 'revisi_item';

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    protected $fillable = [
        'id_revisi',
        'deskripsi',
        'is_checked',
        'checked_by',
        'checked_at'
    ];

    public function revisi()
    {
        return $this->belongsTo(Revisi::class, 'id_revisi', 'id');
    }

    
}
