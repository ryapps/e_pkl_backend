<?php

namespace App\Repositories;

use App\Helpers\UploadHelper;
use App\Interfaces\DivisiInterface;
use App\Models\Divisi;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DivisiCabangRepository extends BaseRepository implements DivisiInterface
{
    public function __construct(Divisi $model)
    {
        $this->model = $model;
    }

    /**
     * Ambil list semua divisi
     */
    public function getAll(): Collection
    {
        return $this->model
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Detail divisi + kategori
     */
    public function findByIdWithKategori(string $id): ?Divisi
    {
        return $this->model
            ->with('kategori')
            ->find($id);
    }

    /**
     * Detail divisi (tanpa relasi tambahan)
     */
    public function findById(string $id): ?Divisi
    {
        return $this->model->find($id);
    }

    /**
     * Create divisi
     */
    public function createWithUser(array $data): Divisi
    {
        return $this->model->create($data);
    }

    /**
     * Update divisi berdasarkan id
     */
    public function updateById(string $id, array $data): ?Divisi
    {
        $divisi = $this->model->find($id);

        if (!$divisi) {
            return null;
        }

        $divisi->update($data);

        return $divisi->fresh();
    }

    /**
     * Delete divisi berdasarkan id
     */
    public function deleteById(string $id): bool
    {
        $divisi = $this->model->find($id);

        if (!$divisi) {
            return false;
        }

        // hapus foto cover jika ada
        if ($divisi->foto_cover) {
            UploadHelper::deleteFile($divisi->foto_cover);
        }

        return (bool) $divisi->delete();
    }

    /**
     * Proses upload foto cover divisi
     */
    public function proccesFotoCover(Divisi $divisi, ?UploadedFile $file): void
    {
        if (!$file) {
            return;
        }

        UploadHelper::deleteFile($divisi->foto_cover);

        $path = UploadHelper::uploadImage($file, 'foto_divisi');

        $divisi->update([
            'foto_cover' => $path,
        ]);
    }

    /**
     * Attach pivot kategori ke divisi
     */
    public function pivotDivisi(Divisi $divisi, array $kategoriData, bool $detachFirst = true): void
    {
        if ($detachFirst) {
            $divisi->kategori()->detach();
        }

        if (empty($kategoriData)) {
            return;
        }

        $pivotData = [];

        foreach ($kategoriData as $item) {
            if (empty($item['id'])) {
                continue;
            }

            $pivotData[$item['id']] = [
                'id'     => (string) Str::uuid(),
                'urutan' => $item['urutan'] ?? 0,
            ];
        }

        if (!empty($pivotData)) {
            $divisi->kategori()->attach($pivotData);
        }
    }
}
