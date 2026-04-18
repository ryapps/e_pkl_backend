<?php 

namespace App\Interfaces;

interface SesiPesertaInterface
{
    public function countBySesi(string $sesiId);

    public function getBySesi(string $sesiId, $request);

    public function findByPeserta(string $pesertaId);

    public function exists(string $sesiId, string $pesertaId): bool;

    public function assign(string $sesiId, string $pesertaId, ?Magang $magang);

    public function removePesertaFromSesi(string $pesertaId, string $sesiId);

    public function destroy(string $pesertaId, string $sesiId): bool;
}