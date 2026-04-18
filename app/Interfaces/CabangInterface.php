<?php

namespace App\Interfaces;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\DeleteInterface;
use App\Interfaces\Base\GetAllInterface;
use App\Interfaces\Base\UpdateInterface;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Model;

interface CabangInterface extends GetAllInterface, CreateInterface, DeleteInterface, UpdateInterface
{
    public function getCabangByPerusahaanId($id);

    // menambahkan function getProfileByUser, updateProfile, dan getPasswordRules
    public function getProfileByUser($user);
    public function updateProfile($cabangId, array $data);
    public function getPasswordRules();

    // menambahkan function getProfileDataUmumCabang
    public function getProfileDataAdminCabang($user);
    public function updateProfileDataAdminCabang($user, array $userPayload, array $perusahaanPayload);
    public function getAlldata();
    public function find(string $id): ?Cabang;
    public function findProfilSett(mixed $id): ?Model;
    public function findByPerusahaan(int $id, $perusahaanId);
    public function getDetailCabang($id);

    // menambahkan function untuk detail statistik perusahaan role superadmin
    public function countCabang($perusahaanId);

}
