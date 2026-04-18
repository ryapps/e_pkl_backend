<?php

namespace App\Http\Handlers;

use App\Repositories\KategoriRepository;

class KategoriHandler
{
    protected $repository;

    public function __construct(KategoriRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getCategories($id = null)
    {
        $kategori = $id
            ? $this->repository->find($id)
            : $this->repository->getAll();

        return $kategori;
    }

    public function simpanKategori(array $data, bool $isUpdate = false, $id = null)
    {
        // Buat atau update kategori
        $category = $isUpdate
            ? $this->repository->update($id, ['nama' => $data['nama']])
            : $this->repository->create(['nama' => $data['nama']]);

        return $category;
    }

    public function deleteCategory(mixed $id)
    {
        $this->repository->delete($id);
        return true;
    }
}
