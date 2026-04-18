<?php

namespace App\Repositories;

use App\Models\Perusahaan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Interfaces\ProfileSuperAdminInterface;

class ProfileSuperAdminRepository implements ProfileSuperAdminInterface
{

    public function __construct(Perusahaan $model)
    {
        $this->model = $model;
    }

     
    
    public function update(array $data): array
    {
        $user = auth()->user();

        // Cek data password
        if (
            !empty($data['password_lama']) ||
            !empty($data['password_baru'])
        ) {

            // Jika salah satu diisi, dua-duanya wajib
            if (
                empty($data['password_lama']) ||
                empty($data['password_baru'])
            ) {
                throw ValidationException::withMessages([
                    'password' => 'Password lama dan password baru wajib diisi.'
                ]);
            }

            // Cek password lama
            if (!Hash::check($data['password_lama'], $user->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => 'Password lama tidak sesuai.'
                ]);
            }

            // Cegah password baru sama dengan lama
            if (Hash::check($data['password_baru'], $user->password)) {
                throw ValidationException::withMessages([
                    'password_baru' => 'Password baru tidak boleh sama dengan password sebelumnya.'
                ]);
            }

            // Hash password baru
            $data['password'] = Hash::make($data['password_baru']);
        }

        // Bersihkan field sensitif
        unset($data['password_lama'], $data['password_baru']);

        // Perbarui data user
        $user->update($data);

        return [
            'user' => $user->fresh(),
        ];
    }


    public function updateAvatar(?UploadedFile $avatar): array
    {
        $user = auth()->user();

        if ($avatar) {

            // Hapus avatar lama (jika ada & valid)
            if (
                $user->avatar &&
                Storage::disk('public')->exists($user->avatar)
            ) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan avatar baru
            $path = $avatar->store('avatar', 'public');

            $user->avatar = $path;
            $user->save();
        }

        return [
            'user' => $user->fresh(),
        ];
    }

}