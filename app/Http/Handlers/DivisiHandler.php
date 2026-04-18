<?php

namespace App\Http\Handlers;

use App\Helpers\UploadHelper;
use App\Models\Divisi;
use App\Models\Kategori;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DivisiHandler
{
    public function createWithBusinessLogic(array $data): Divisi
{
    $user = auth()->user();
    // ROLE PERUSAHAAN
    if ($user->perusahaan && $user->perusahaan->id) {
        $data['id_perusahaan'] = $user->perusahaan->id;
    }

    // ROLE CABANG
    if (
        empty($data['id_cabang']) &&
        $user->cabang && $user->cabang->perusahaan
    ) {
        $data['id_cabang'] = $user->cabang->id;
        $data['id_perusahaan'] = $user->cabang->perusahaan->id;
    }

    // Simpan kategori dulu
    $kategori = $data['kategori'] ?? null;
    unset($data['kategori']);

    // Create divisi
    $divisi = Divisi::create($data);

    // Restore kategori
    $data['kategori'] = $kategori;

    return $this->processAfterSave($divisi, $data);
}

    public function processAfterSave(Divisi $divisi, array $data, bool $isUpdate = false): Divisi
    {
        // Upload foto
        if (!empty($data['foto_cover']) && $data['foto_cover'] instanceof UploadedFile) {
            if ($isUpdate && $divisi->foto_cover) {
                UploadHelper::deleteFile($divisi->foto_cover);
            }

            $path = UploadHelper::uploadImage($data['foto_cover'], 'foto_divisi');
            $divisi->update(['foto_cover' => $path]);
        }

        // Reset kategori saat update
        if ($isUpdate) {
            $divisi->kategori()->detach();
        }

       if (!empty($data['kategori']) && is_array($data['kategori'])) {
    foreach ($data['kategori'] as $item) {
        if (!isset($item['id'])) continue;

        $kategori = Kategori::find($item['id']);
        if (!$kategori) continue;

        $divisi->kategori()->attach($kategori->id, [
            'id' => (string) Str::uuid(),
            'urutan' => $item['urutan'] ?? 0,
        ]);
    }
}


        return $divisi->load('kategori');
    }
}
