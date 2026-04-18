<?php

namespace App\Interfaces;

interface PiketPesertaInterface
{
    // Tambah peserta ke piket
    public function attachPeserta(string $piketId, array $pesertaIds);

    // Hapus peserta dari piket
    public function detachPeserta(string $piketId, array $pesertaIds);

    public function exists(string $piketId, string $pesertaId): bool;

    public function pesertaExists(string $pesertaId): bool;
}

