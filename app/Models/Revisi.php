<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Revisi extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'revisi';

    protected $fillable = [
        'id_peserta',
        'id_route',
        'tahap_revisi',
        'no_urut',
        'revisi_text',
        'is_checked',
        'checked_by',
        'checked_at'
    ];

    protected $casts = [
        'is_checked' => 'boolean',
        'checked_at' => 'datetime',
    ];

    // Relationship ke Peserta
    public function peserta()
    {
        return $this->belongsTo(PesertaDetail::class, 'id_peserta', 'id');
    }

    // Relationship ke Mentor yang centang
    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'checked_by', 'id');
    }

    // Relationship ke Route (kalau ada model Route)
    public function route()
    {
        return $this->belongsTo(Route::class, 'id_route', 'id');
    }

    // Scope untuk filter berdasarkan tahap revisi
    public function scopeTahap($query, $tahap)
    {
        return $query->where('tahap_revisi', $tahap);
    }

    // Scope untuk filter peserta tertentu
    public function scopePeserta($query, $pesertaId)
    {
        return $query->where('id_peserta', $pesertaId);
    }
}