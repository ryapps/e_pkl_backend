<?php

namespace App\Http\Handlers;

use App\Models\Perusahaan;
use App\Helpers\UploadHelper;
use App\Interfaces\UserInterface;
use Illuminate\Http\UploadedFile;
use App\Interfaces\PerusahaanInterface;
use App\Interfaces\ProfileSuperAdminInterface;
use App\Interfaces\SuperAdminInterface;
use App\Repositories\ProfileSuperAdminRepository;
use App\Repositories\SuperAdminRepository;

class SuperAdminHandler
{
    protected UserInterface $userRepository;

    protected SuperAdminInterface $interface;

    protected SuperAdminRepository $superAdminRepository;

    public function __construct(SuperAdminInterface $interface, SuperAdminRepository $superAdminRepository, UserInterface $userRepository)
    {
        $this->interface = $interface;
        $this->superAdminRepository = $superAdminRepository;
        $this->userRepository = $userRepository;
    }

    // profile

    public function update(Perusahaan $perusahaan, array $input): Perusahaan
    {
        $allowedFields = Perusahaan::updatableFields();

        // Ambil hanya data yang boleh diupdate
        $data = array_intersect_key($input, array_flip($allowedFields));

        // Tambahkan id_user
        $data['id_user'] = auth()->id();

        $perusahaan->update($data);

        return $perusahaan->fresh();
    }

}
