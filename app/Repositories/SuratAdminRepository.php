<?php

namespace App\Repositories;

use App\Models\Surat;
use Illuminate\Support\Arr;
use InvalidArgumentException;
use App\Models\SuratPenerimaan;
use App\Models\SuratPeringatan;
use App\Interfaces\SuratAdminInterface;
use App\Http\Resources\SuratAdminResource;

class SuratAdminRepository implements SuratAdminInterface
{

    public function createSurat(array $data): Surat
    {
        return Surat::create($data);
    }

    public function createPenerimaan(array $data): SuratPenerimaan
    {
        return SuratPenerimaan::create($data);
    }

    public function createPeringatan(array $data): SuratPeringatan
    {
        return SuratPeringatan::create($data);
    }

    public function updateSurat(Surat $surat, array $data): Surat
    {
        $surat->update($data);
        return $surat;
    }

    public function updatePeringatan(SuratPeringatan $peringatan, array $data): SuratPeringatan
    {
        $peringatan->update($data);
        return $peringatan;
    }

    public function findSurat(string $id): Surat
    {
        return Surat::with(['peringatan', 'penerimaan'])->findOrFail($id);
    }

    public function deleteSurat(Surat $surat): void
    {
        $surat->delete();
    }

    public function deletePeringatan(SuratPeringatan $peringatan): void
    {
        $peringatan->delete();
    }

    public function deletePenerimaan(SuratPenerimaan $penerimaan): void
    {
        $penerimaan->delete();
    }
}
