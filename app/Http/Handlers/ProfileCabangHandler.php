<?php

namespace App\Http\Handlers;

use App\Helpers\UploadHelper;
use App\Interfaces\CabangInterface;
use Illuminate\Support\Facades\Hash;
use App\Models\AdminCabang;

class ProfileCabangHandler
{
    protected $repo;

    public function __construct(CabangInterface $repo)
    {
        $this->repo = $repo;
    }

    public function updateProfileAdminCabang($request)
    {
        $user = $request->user();

        $oldAvatar = $user->avatar;

        // Upload avatar baru (jika ada)
        if ($request->hasFile('avatar')) {
            UploadHelper::deleteFile($oldAvatar);
            $newAvatar = UploadHelper::uploadImage($request->file('avatar'), 'avatar');
        } else {
            $newAvatar = $oldAvatar;
        }
        // payload user
        $userPayload = [
            'nama'     => $request->nama,
            'email'    => $request->email,
            'telepon'  => $request->input('nomor_hp', $request->telepon),
            'avatar'   => $newAvatar,
        ];

        // Handle password update: allow initial set when current password is null,
        // or verify old password matches before updating
        if ($request->filled('new_password')) {
            $old = $request->input('old_password');

            if (is_null($user->password) || Hash::check($old, $user->password)) {
                $userPayload['password'] = Hash::make($request->input('new_password'));
            } else {
                throw new \Exception('Password lama tidak cocok');
            }
        }

        // payload perusahaan
        $perusahaanPayload = [
            'deskripsi' => $request->deskripsi
        ];



        $updated = $this->repo->updateProfileDataAdminCabang($user, $userPayload, $perusahaanPayload);

        if (!$updated) {
            throw new \Exception("Gagal mengupdate profile admin cabang");
        }

        // Synchronize nomor_hp to admin_cabang table if admin record exists
        try {
            $admin = AdminCabang::where('id_user', $user->id)
                ->orWhere('id_cabang', $user->id_cabang_aktif)
                ->first();

            if ($admin) {
                $admin->nomor_hp = $userPayload['telepon'];
                $admin->save();
            }
        } catch (\Throwable $e) {
            // don't fail the whole request if sync fails
            logger()->warning('Failed to sync admin_cabang.nomor_hp: ' . $e->getMessage());
        }

        return $updated;
    }
}
