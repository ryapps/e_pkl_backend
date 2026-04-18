<?php

namespace App\Http\Handlers;

use App\Interfaces\CabangInterface;
use App\Interfaces\UserInterface;

class ProfilSettingCabang
{
    private CabangInterface $cabangInterface;
    private UserInterface $userInterface;

    public function __construct(CabangInterface $cabangInterface, UserInterface $userInterface)
    {
        $this->cabangInterface = $cabangInterface;
        $this->userInterface = $userInterface;
    }

    public function profilSettingHandler()
    {
        $user = auth()->user();

        // Cari data cabang di kolom id_cabang_aktif milik user
        $cabang = $this->cabangInterface->findProfilSett($user->id_cabang_aktif);

        // Jika user tidak punya cabang tangkap validasi error
        if (!$cabang) {
            throw new \Exception('Cabang aktif tidak ditemukan atau telah dihapus');
        }

        return $cabang;
    }

    public function deleteCabang($id)
    {
        $user = auth()->user();

        // Cari data cabang milik perusahaan user
        $cabang = $user->perusahaan->cabang()->where('id', $id)->exists();

        // Tangkap validasi jika salah satu tidak sesuai
        if (!$cabang) {
            throw new \Exception('Cabang tidak valid untuk perusahaan ini');
        }

        // Saat cabang di hapus, sett null di tabel user kolom cabang aktif
        if ($user->id_cabang_aktif === $id) {
            $this->userInterface->update($user->id, ['id_cabang_aktif' => null]);
        }

        $this->cabangInterface->delete($id);
    }
}