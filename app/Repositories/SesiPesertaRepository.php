<?php

namespace App\Repositories;

use App\Interfaces\SesiPesertaInterface;
use App\Models\Magang;
use App\Models\SesiPeserta;

class SesiPesertaRepository implements SesiPesertaInterface
{
    public function __construct(
        protected SesiPeserta $sesiPeserta,
        protected Magang $magang
    ){}

    public function countBySesi(string $sesiId)
    {
        return $this->sesiPeserta->where('sesi_id', $sesiId)->count();
    }
    
  public function getBySesi(string $sesiId, $request)
   {
    $query = $this->sesiPeserta
        ->with([
            'magang:id,id_peserta,created_at',
            'magang.peserta:id,nama,id_divisi'
        ])
        ->join('magang', 'magang.id', '=', 'sesi_peserta.magang_id')
        ->where('sesi_peserta.sesi_id', $sesiId)
        ->select('sesi_peserta.*');

    if ($request->from) {
        $query->whereDate('magang.created_at', '>=', $request->from);
    }

    if ($request->to) {
        $query->whereDate('magang.created_at', '<=', $request->to);
    }

    if ($request->divisi) {
        $query->whereHas('magang.peserta', function ($q) use ($request) {
            $q->where('id_divisi', $request->divisi);
        });
    }

    if ($request->sort) {
        switch ($request->sort) {

            case 'newest':
                $query->orderBy('magang.created_at', 'desc');
                break;

            case 'oldest':
                $query->orderBy('magang.created_at', 'asc');
                break;

            case 'a-z':
                $query->orderBy('peserta.nama', 'asc');
                break;

            case 'z-a':
                $query->orderBy('peserta.nama', 'desc');
                break;

            default:
                $query->latest();
                break;
        }
    } else {
        $query->orderBy('magang.created_at', 'desc');
    }

    return $query->get();
    }

    public function findByPeserta(string $pesertaId)
    {
        return $this->sesiPeserta->where('peserta_id', $pesertaId)->latest()->first();
    }

    public function exists(string $sesiId, string $pesertaId): bool
    {
        return $this->sesiPeserta->where([
            'sesi_id' => $sesiId,
            'peserta_id' => $pesertaId
        ])->exists();
    }

    public function assign(string $sesiId, string $pesertaId, ?Magang $magang)
    {
        return $this->sesiPeserta->create([
            'sesi_id' => $sesiId,
            'peserta_id' => $pesertaId,
            'magang_id' => $magang->id
        ]);
    }

    public function removePesertaFromSesi(string $pesertaId, string $sesiId) 
    {
        return $this->sesiPeserta->where([
        'sesi_id' => $sesiId,
        'peserta_id' => $pesertaId
       ])->delete();
    }
   
    public function destroy(string $pesertaId, string $sesiId): bool
    {
        $deleted = $this->sesiPeserta->where([
           'sesi_id' => $sesiId,
           'peserta_id' => $pesertaId
        ])->delete();

        if (!$deleted) {
           throw new \Exception('Peserta tidak ditemukan pada sesi');
        }

        return true;
    }
}