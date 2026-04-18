<?php

namespace App\Http\Handlers;

use App\Helpers\UploadHelper;
use App\Interfaces\AdminPerusahaanInterface;
use App\Interfaces\FotoInterface;
use App\Interfaces\UserInterface;
use Cache;
use Str;

class AdminPerusahaanHandler
{
    // dependency injection interface admin perusahaan, user, dan foto
    public function __construct(protected AdminPerusahaanInterface $adminInterface, protected UserInterface $userInterface, protected FotoInterface $foto)
    {
    }

    public function handleCreate(array $data)
    {
        // hash password sebelum disimpan
        $data['password'] = bcrypt($data['password']);
        // cek apakah perusahaan sudah ada isinya atau tidak
        if (!$data['perusahaan']) {
            throw new \Exception("Lengkapi profil perusahaan anda terlebih dahulu");
        }

        // buat user baru
        $foto_path = UploadHelper::uploadImage($data['avatar'], 'admin');
        $data['avatar'] = $foto_path;
        $user = $this->userInterface->create($data);

        // tambahkan role untuk user tersebut
        $user->assignRole('admin');
        $id_user = $user->id;
        // buat data admin perusahaan baru
        $data['id_perusahaan'] = $data['perusahaan']->id;
        $data['id_user'] = $id_user;
        $admin = $this->adminInterface->create($data);

        return $admin;
    }

    public function handleUpdate(string $id, array $data)
    {
        // ambil data admin perusahaan berdasarkan id
        $admin = $this->adminInterface->find($id);
        // cek apakah perusahaan sudah ada isinya atau tidak
        if (!$data['perusahaan']) {
            throw new \Exception("Lengkapi profil perusahaan anda terlebih dahulu");
        }

        // cek apakah ada password yang diupdate atau tidak, jika iya maka hash password tersebut
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        // cek apakah ada foto yang diupdate atau tidak, jika iya maka upload foto tersebut
        if (isset($data['avatar'])) {
            $foto_path = UploadHelper::uploadImage($data['avatar'], 'admin');
            $data['avatar'] = $foto_path;
            // $this->foto->create($admin->id, 'foto', 'admin', $foto_path);
        }

        // update data admin perusahaan dan user
        $id_user = $admin->user->id;
        $admin = $this->adminInterface->update($id, $data);
        $this->userInterface->update($id_user, $data);

        return $admin;
    }

    public function deleteAdmin(string $id)
    {
        // ambil data admin perusahaan, foto
        $admin = $this->adminInterface->find($id);
        $foto_path = $this->userInterface->findId($admin->id_user)->avatar;
        // hapus file foto dari storage
        UploadHelper::deleteFile($foto_path);

        // hapus data admin perusahaan, user, dan foto dari database
        $this->adminInterface->delete($id);
        // $this->userInterface->delete($admin->id_user);
        // $this->foto->delete($foto_path->id);

        return;
    }
}
