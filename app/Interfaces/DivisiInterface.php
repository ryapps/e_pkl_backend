<?php

namespace App\Interfaces;

use App\Models\Divisi;
use Illuminate\Database\Eloquent\Collection;

interface DivisiInterface
{
    /**
     * Ambil list divisi (dengan filter & sorting)
     */
    public function getDivisiPerusahaan($idCabang = null);
    public function getDivisiCabang();
    
    public function getAll(): Collection;

    /**
     * Detail divisi + kategori
     */
    public function findByIdWithKategori(string $id): ?Divisi;

    /**
     * Detail divisi (tanpa relasi)
     */
    public function findById(string $id): ?Divisi;

    /**
     * Create divisi
     */
    public function createWithUser(array $data): Divisi;

    /**
     * Update divisi
     */
    public function updateById(string $id, array $data): ?Divisi;

    /**
     * Delete divisi
     */
    public function deleteById(string $id): bool;
}
