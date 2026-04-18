<?php

namespace App\Interfaces;

use App\Models\User;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\UpdateInterface;
use App\Interfaces\Eloquent\ShowInterface;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface PerusahaanInterface extends CreateInterface,  UpdateInterface, ShowInterface
{
    public function findByUser($id);
    public function getAll();
    public function getPesertaByPerusahaan(string $perusahaanId);
    public function getPerusahaanWithCounts(array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function searchAndFilter(?string $nama, ?string $lokasi);
    public function paginate(int $perPage = 10);
    //menambahkan getCabangByPerusahaan untuk menyambungkan ke repository
    public function getCabangByPerusahaan($perusahaanId);
    //menambahkan pagination untuk perusahaan list get by perusahaan
    public function getCabangByPerusahaanPaginated($perusahaanId, $perPage);
    public function changeStatus($id, bool $status);
    //update data profile admin perusahaan
    public function updateProfileAdmin($perusahaanId, array $data);
    //get data profile admin perusahaan
    public function getProfileAdmin(): mixed;
    //show data perusahaan
    public function showPerusahaan();
}
