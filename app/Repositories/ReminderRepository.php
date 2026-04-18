<?php

namespace App\Repositories;

use App\Models\Piket;
use App\Models\Jurnal;
use App\Models\Presentasi;
use App\Models\JadwalPresentasi;
use App\Interfaces\ReminderInterface;
use Illuminate\Database\Eloquent\Collection;

class ReminderRepository implements ReminderInterface
{
    public function checkJurnal(string $pesertaId): array
    {
        $sudahIsi = Jurnal::where('id_peserta', $pesertaId)
            ->whereDate('tanggal', today())
            ->exists();

        return [
            
            'status' => $sudahIsi ? 'sudah' : 'belum',
            'pesan'  => $sudahIsi ? 'Sudah isi jurnal hari ini' : 'Belum isi jurnal hari ini',
        ];
    }

    public function getPresentasi(string $pesertaId) : Collection
    {
        return Presentasi::where('id_peserta', $pesertaId)->get();
    }

    public function getPiket(string $pesertaId) : Collection
    {
        return Piket::whereHas('peserta', function ($q) use ($pesertaId) {
            $q->where('id_peserta', $pesertaId);
        })->with(['cabang','peserta.user'])->get();
    }
    
    // public function getPiket(string $pesertaId): array
    // {
    //     return Piket::whereHas('peserta', function ($q) use ($pesertaId) {
    //         $q->where('peserta.id', $pesertaId);
    //     })->with('cabang')->get();
    // }
}