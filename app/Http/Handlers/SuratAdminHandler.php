<?php

namespace App\Http\Handlers;

use App\Models\Surat;
use InvalidArgumentException;
use App\Models\SuratPenerimaan;
use App\Models\SuratPeringatan;
use App\Interfaces\SuratAdminInterface;
use App\Repositories\SuratAdminRepository;


class SuratAdminHandler
{
    protected SuratAdminInterface $interface;
    protected SuratAdminRepository $repository;

    public function __construct(SuratAdminInterface $interface, SuratAdminRepository $repository)
    {
        $this->interface = $interface;
        $this->repository = $repository;
    }

    public function create(array $data)
    {
        $surat = $this->repository->createSurat($data);

        $data['surat_id'] = $surat->id;

        match ($data['jenis']) {
            'penerimaan' => $this->repository->createPenerimaan($data),
            'peringatan' => $this->repository->createPeringatan($data),
            default => throw new InvalidArgumentException('Jenis surat tidak valid'),
        };

        return $surat;
    }

    public function update(string $id, array $data)
    {
        $surat = $this->repository->findSurat($id);
        if ($surat->jenis !== 'peringatan') {
            throw new InvalidArgumentException('Surat ini bukan surat peringatan');
        }
        $this->repository->updateSurat($surat, [
            'no_surat' => $data['nomor_surat'] ?? $surat->no_surat,
            'keterangan_surat' => $data['keterangan_sp'],
        ]);

        $peringatan = $surat->peringatan;
        if (!$peringatan) {
            throw new InvalidArgumentException('Detail surat peringatan tidak ditemukan');
        }

        $this->repository->updatePeringatan($peringatan, $data);
        // return $surat->fresh(['peringatan']);

        return $this->repository->findSurat($id)->load('peringatan');
    }

    public function delete(string $id): void
    {
        $surat = $this->repository->findSurat($id);

        if ($surat->jenis === 'peringatan' && $surat->peringatan) {
            $this->repository->deletePeringatan($surat->peringatan);
        }

        if ($surat->jenis === 'penerimaan' && $surat->penerimaan) {
            $this->repository->deletePenerimaan($surat->penerimaan);
        }

        $this->repository->deleteSurat($surat);
    }
}
