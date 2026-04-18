<?php

namespace App\Http\Handlers;

use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Interfaces\AdminCabangInterface;
use App\Http\Requests\AdminCabangRequest;

class AdminCabangHandler
{
    protected $repo;

    public function __construct(AdminCabangInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * @param array $data  validated request data
     * @return \App\Models\AdminCabang
     * @throws \Exception
     */


    public function store(array $data)
    {
        if (empty($data['id_user']) || empty($data['id_cabang'])) {
            throw new Exception('id_user atau id_cabang tidak ditemukan pada payload.');
        }

        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $data['avatar'] = $data['avatar']->store('admin/avatar', 'public');
        } else {
            // pastikan tidak memasukkan temp object ke DB
            unset($data['avatar']);
        }

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'cabang';

        $admin = $this->repo->create($data);
        return $admin->load(['user', 'cabang']);
    }


  public function update(array $data, $id)
{
    if (!empty($data['password'])) {
        $data['password'] = Hash::make($data['password']);
    } else {
        unset($data['password']);
    }

    $oldAvatar = $this->repo->getAvatar($id);

    if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {

        if ($oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        $data['avatar'] = $data['avatar']->store('admin/avatar', 'public');
    } else {
        unset($data['avatar']);
    }

    $this->repo->updateById($id, $data);

    return $this->repo->findById($id);
}


    public function destroy($id)
{
    $admin = $this->repo->findById($id);
    if (!$admin) {
        throw new \Exception("Admin tidak ditemukan");
    }

    // Hapus avatar
    if ($admin->avatar) {
        Storage::disk('public')->delete($admin->avatar);
    }

    // Hapus admin cabang
    return $this->repo->deleteById($id);

}

}