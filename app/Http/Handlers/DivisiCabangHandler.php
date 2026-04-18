<?php

namespace App\Http\Handlers;

use App\Repositories\DivisiCabangRepository;
use App\Helpers\UploadHelper;
use App\Models\Divisi;

class DivisiCabangHandler
{
    private DivisiCabangRepository $repository;

    public function __construct(DivisiCabangRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(string $idCabang)
    {
        return $this->repository->getAll($idCabang);
    }

    public function getDetailDivisi(string $id): ?Divisi
    {
        return $this->repository->findById($id);
    }

    public function create(array $data, $user = null): Divisi
    {
        $foto     = $data['foto_cover'] ?? null;
        $kategori = $data['kategori'] ?? [];

        // Otomatis isi id_cabang dari berbagai sumber
        if ($user) {
            // Coba dari id_cabang_aktif
            if (isset($user->id_cabang_aktif) && !empty($user->id_cabang_aktif)) {
                $data['id_cabang'] = $user->id_cabang_aktif;
            }
            // Coba dari relasi admin_cabang
            elseif (isset($user->admin_cabang) && isset($user->admin_cabang->id_cabang)) {
                $data['id_cabang'] = $user->admin_cabang->id_cabang;
            }
            // Coba dari relasi mentor
            elseif (isset($user->mentor) && isset($user->mentor->id_cabang)) {
                $data['id_cabang'] = $user->mentor->id_cabang;
            }
        }

        // Pastikan id_perusahaan diisi dari relasi cabang
        if (!empty($data['id_cabang'])) {
            $cabang = \App\Models\Cabang::with('perusahaan')->find($data['id_cabang']);
            if ($cabang && $cabang->perusahaan) {
                $data['id_perusahaan'] = $cabang->perusahaan->id;
            }
        }

        unset($data['foto_cover'], $data['kategori']);

        $divisi = $this->repository->store($data);

        if ($foto) {
            $this->repository->proccesFotoCover($divisi, $foto);
        }

        $this->repository->pivotDivisi($divisi, $kategori);

        return $divisi->load('kategori');
    }

    public function update(string $id, array $data): Divisi
    {
        $divisi = $this->repository->findById($id);

        if (!$divisi) {
            throw new \Exception('Divisi tidak ditemukan');
        }

        $foto     = $data['foto_cover'] ?? null;
        $kategori = $data['kategori'] ?? null;

        unset($data['foto_cover'], $data['kategori']);

        if (!empty($data)) {
            $this->repository->updateById($id, $data);
        }

        if ($foto) {
            $this->repository->proccesFotoCover($divisi, $foto);
        }

        if ($kategori !== null) {
            $this->repository->pivotDivisi($divisi, $kategori);
        }

        return $divisi->load('kategori');
    }

    public function delete(string $id): void
    {
        $divisi = $this->repository->findById($id);

        if (!$divisi) {
            throw new \Exception('Divisi tidak ditemukan');
        }

        UploadHelper::deleteFile($divisi->foto_cover);

        $this->repository->deleteById($id);
    }
}
