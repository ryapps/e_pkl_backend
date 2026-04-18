<?php

namespace App\Repositories;

use App\Interfaces\PiketPesertaInterface;
use App\Models\Piket;
use App\Models\PiketPeserta;
use App\Models\Peserta;

class PiketPesertaRepository implements PiketPesertaInterface
{
    public function attachPeserta(string $piketId, array $pesertaIds)
    {
        $piket = Piket::findOrFail($piketId);

        // ambil peserta yang sudah terdaftar (pakai id peserta)
        $existing = $piket->peserta->pluck('id')->toArray();
        $duplicates = array_intersect($existing, $pesertaIds);

        if (!empty($duplicates)) {
            throw new \Exception("Beberapa peserta sudah terdaftar di piket.");
        }

        // attach aman karena FK sudah diset di relasi
        $piket->peserta()->attach($pesertaIds);
    }

    public function detachPeserta(string $piketId, array $pesertaIds)
    {
        $piket = Piket::findOrFail($piketId);

        $existing = $piket->peserta->pluck('id')->toArray();
        $notFound = array_diff($pesertaIds, $existing);

        if (!empty($notFound)) {
            throw new \Exception("Beberapa peserta tidak ditemukan di piket.");
        }

        $piket->peserta()->detach($pesertaIds);
    }

    public function exists(string $piketId, string $pesertaId): bool
    {
        return PiketPeserta::where('id_piket', $piketId)
            ->where('id_peserta', $pesertaId)
            ->exists();
    }

    public function pesertaExists(string $pesertaId): bool
    {
        return Peserta::where('id', $pesertaId)->exists();
    }
}
