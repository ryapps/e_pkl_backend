<?php

namespace App\Http\Handlers;

use App\Helpers\Api;
use App\Helpers\Enum\RoleEnum;
use App\Helpers\UploadHelper;
use App\Interfaces\FotoInterface;
use App\Interfaces\UserInterface;
use App\Interfaces\CabangInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class CabangHandler
{
    public function __construct(
        private CabangInterface $cabangInterface,
        private FotoInterface $foto,
        private UserInterface $userInterface
    ) {}

    public function handleCreate(array $data)
    {
        $user = auth()->user();

        // pengecekan jika user belum punya perusahaan makan tidak bisa membuat cabang
        if (!$user->perusahaan) {
            throw new \Exception("Lengkapi profil perusahaan anda terlebih dahulu");
        }

        // bikin user cabang
        $userData = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'telepon' => $data['telepon'],
            'password' => Hash::make($data['password']),
            'id_cabang_aktif' => null,
        ];

        $userCabang = $this->userInterface->create($userData);

        $this->userInterface->assignRole($userCabang, RoleEnum::CABANG->value);

        // prepare data cabang
        $dataCabang = collect($data)->except(['password', 'password_confirmation'])->toArray();
        $dataCabang['id_perusahaan'] = $user->perusahaan->id;
        $dataCabang['id_user'] = $userCabang->id;
        // assign user role cabang

        // buat data cabang
        $cabang = $this->cabangInterface->create($dataCabang);

        $this->userInterface->update($userCabang->id, ['id_cabang_aktif' => $cabang->id]);

        // pengecekan foto & upload foto
        $files = [
            'logo' => 'logo',
            'profil_cover' => 'profil_cover',
        ];

        foreach ($files as $key => $type) {
            if (!empty($data[$key])) {
                Log::info("Processing file: {$key} with type: {$type}");
                try {
                    // memakai upload helper dan membuat data foto
                    $foto_path = UploadHelper::uploadImage($data[$key], 'cabang');
                    $this->foto->create($cabang->id, $type, 'cabang', $foto_path);
                    Log::info("File processed successfully", ['result' => $foto_path]);
                } catch (\Exception $e) {
                    Log::error("Failed to process {$key}", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
        }

        return $cabang;
    }

    public function handleUpdate(array $data, $id)
    {
        $user = auth()->user();

        // pengecekan jika user belum punya perusahaan maka tidak bisa update cabang
        if (!$user->perusahaan) {
            throw new \Exception("Lengkapi profil perusahaan anda terlebih dahulu");
        }

        // Ambil cabang untuk validasi & get user_id
        $cabang = $this->cabangInterface->find($id);

        // 1. Update user cabang jika ada perubahan email/password
        $userCabang = $cabang->user;

        $userUpdateData = [];

        if (isset($data['nama'])) {
            $userUpdateData['nama'] = $data['nama'];
        }

        if (isset($data['email'])) {
            $userUpdateData['email'] = $data['email'];
        }

        if (isset($data['telepon'])) {
            $userUpdateData['telepon'] = $data['telepon'];
        }

        if (isset($data['password'])) {
            $userUpdateData['password'] = Hash::make($data['password']);
        }

        if (!empty($userUpdateData)) {
            $this->userInterface->update($userCabang->id, $userUpdateData);
        }

        // 2. Prepare data cabang (exclude password fields)
        $dataCabang = collect($data)->except(['password', 'password_confirmation'])->toArray();

        // 3. Update data cabang
        $cabang = $this->cabangInterface->update($id, $dataCabang);

        // 4. Upload foto
        $files = [
            'logo' => 'logo',
            'profil_cover' => 'profil_cover',
        ];

        foreach ($files as $key => $type) {
            if (!empty($data[$key])) {
                Log::info("Processing file: {$key} with type: {$type}");

                $fotoLama = $this->foto->findFotoLama($id, $type);

                // hapus foto lama (jika ada)
                if ($fotoLama) {
                    UploadHelper::deleteFile($fotoLama->path);
                    $fotoLama->delete();
                }

                try {
                    $foto_path = UploadHelper::uploadImage($data[$key], 'cabang');
                    $this->foto->create($cabang->id, $type, 'cabang', $foto_path);
                    Log::info("File processed successfully", ['result' => $foto_path]);
                } catch (\Exception $e) {
                    Log::error("Failed to process {$key}", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
        }

        return $cabang;
    }


    public function deleteCabang($id)
    {
        $user = auth()->user();

        // Validasi: cabang harus milik perusahaan yang login
        $cabang = $this->cabangInterface->find($id);

        // Ambil user_id sebelum cabang dihapus
        $userCabangId = $cabang->id_cabang;

        // Hapus foto dari storage
        $dataFoto = $this->foto->find($id);

        foreach ($dataFoto as $foto) {
            UploadHelper::deleteFile($foto->path);
            $this->foto->delete($foto->id);
        }

        // Hapus data cabang
        $this->cabangInterface->delete($id);

        // Hapus user cabang juga
        if ($userCabangId) {
            $this->userInterface->delete($userCabangId);
        }

        return true;
    }

    public function setCabangAktif(mixed $idCabang)
    {
        $user = auth()->user();

        $this->userInterface->update($user->id, ['id_cabang_aktif' => $idCabang]);
        $cabang = $this->cabangInterface->find($idCabang);

        return $cabang;
    }
}
