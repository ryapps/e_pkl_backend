<?php

namespace App\Http\Handlers;

use App\Models\Perusahaan;
use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use App\Repositories\PerusahaanRepository;
use App\Http\Resources\PerusahaanAdminProfilResource;

class PerusahaanHandler
{
    protected $repository;
    protected $userRepository;
    public function __construct(PerusahaanRepository $repository, UserRepository $userRepository)
    {
        $this->repository = $repository;
        $this->userRepository = $userRepository;
    }

    public function simpanDataDiri(array $data, bool $isUpdate = false)
    {
        $user = auth()->user();

        if (!$isUpdate && $user->perusahaan) {
            throw new \Exception('Perusahaan sudah terdaftar');
        }

        if ($isUpdate && !$user->perusahaan) {
            throw new \Exception('Perusahaan belum terdaftar');
        }

        // Update data user
        $userData = [];
        if (isset($data['nama'])) {
        $userData['nama'] = $data['nama'];
        }

        if (isset($data['telepon'])) {
            $userData['telepon'] = $data['telepon'];
        }

        // Tambahin email jika ada
        if (isset($data['email'])) {
            $userData['email'] = $data['email'];
        }

        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $userData['avatar'] = UploadHelper::uploadImage($data['avatar'], "users/avatar");
        }

        $this->userRepository->update($user->id, $userData);

        // Upload file perusahaan DULU
        $fileUploads = [];

        if (isset($data['npwp_perusahaan']) && $data['npwp_perusahaan'] instanceof UploadedFile) {
            $fileUploads['npwp_perusahaan'] = UploadHelper::uploadImage(
                $data['npwp_perusahaan'],
                'perusahaan/npwp'
            );
        }

        if (isset($data['legalitas_perusahaan']) && $data['legalitas_perusahaan'] instanceof UploadedFile) {
            $fileUploads['legalitas_perusahaan'] = UploadHelper::uploadImage(
                $data['legalitas_perusahaan'],
                'perusahaan/legalitas'
            );
        }

        if (isset($data['profil_background']) && $data['profil_background'] instanceof UploadedFile) {
            $fileUploads['profil_background'] = UploadHelper::uploadImage(
                $data['profil_background'],
                'perusahaan/background'
            );
        }

        // Prepare payload perusahaan (exclude file objects, include uploaded paths)
        $payloadPerusahaan = collect($data)
            ->except(['avatar', 'npwp_perusahaan', 'legalitas_perusahaan', 'profil_background', 'email'])
            ->merge($fileUploads) // gabung dengan path file yang udah di-upload
            ->toArray();

        // Tambahin id_user untuk create
        if (!$isUpdate) {
            $payloadPerusahaan['id_user'] = $user->id;
            $payloadPerusahaan['is_active'] = 1;
        }

        // Create atau update perusahaan
        $perusahaan = $isUpdate
            ? $this->repository->update($user->perusahaan->id, $payloadPerusahaan)
            : $this->repository->create($payloadPerusahaan);

        return $perusahaan->load(['user']);
    }

    public function downloadImage($folder, $file, $year, $month, $filename)
    { //download image berdasarkan format di storage
        {
            $path = storage_path("app/public/{$folder}/{$file}/{$year}/{$month}/{$filename}");
            if (! file_exists($path)) {
                abort(404, 'file tidak ditemukan');
            }
            return response()->download($path, $filename);
        }
    }

    // update profile admin perusahaan berdasarkan perusahaanId dan data yang diberikan
    public function updateProfileAdmin(array $data)
    {
        $user = auth()->user();

        // update avatar jika ada
        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $data['avatar'] = UploadHelper::uploadImage($data['avatar'], "users/avatar");
        }
        // hash password baru jika ada
        if (!empty($data['password_baru'])) {
            $data['password'] = Hash::make($data['password_baru']);
        }
        // update password user jika ada
        if (!empty($data['password_baru'])) {
            $this->userRepository->update($user->id, $data);
        }
        // return data terbaru
        return $user->refresh();
    }


    // ambil profil admin perusahaan berdasarkan perusahaanId
    public function getProfileAdminPerusahaan()
    {
        $user = auth()->user();
        $perusahaan = $this->userRepository->findId($user->id);

        if (!$perusahaan) {
            return null;
        }

        return new PerusahaanAdminProfilResource($perusahaan);
    }
}
