<?php

namespace App\Http\Handlers;

use Exception;
use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;
use App\Repositories\FotoRepository;

class FotoHandler
{
    protected $repository;

    public function __construct(FotoRepository $repository)
    {
        $this->repository = $repository;
    }

    // handle create image
    public function handleCreate($id_referensi, UploadedFile $file, string $type, string $context, string $uploadPath = 'photos')
    {
        $path = UploadHelper::uploadImage($file, $uploadPath);
        return $this->repository->create($id_referensi, $type, $context, $path);
    }

    // handle update image
    public function handleUpdate($id_referensi, UploadedFile $file, string $type, string $context, string $uploadPath = 'photos')
    {
        $fotoLama = $this->repository->getByTypeandReferenceId($type, $id_referensi, $context);

        // hapus foto lama jika ada
        if ($fotoLama && $fotoLama->path) {
            UploadHelper::deleteFile($fotoLama->path);
        }

        // upload baru
        $path = UploadHelper::uploadImage($file, $uploadPath);
    
        if ($fotoLama) {
            $fotoLama->update(['path' => $path]);
            return $fotoLama;
        }

        return $this->repository->create($id_referensi, $type, $context, $path);
    }

    // handle delete image
    public function handleDelete(string $id)
    {
        $foto = $this->repository->find($id);

        if (!$foto) {
            throw new Exception('Foto tidak ditemukan');
        }

        // Delete file dari storage
        if ($foto->path) {
            UploadHelper::deleteFile($foto->path);
        }

        // Delete record dari database
        $this->repository->delete($id);
    }

    // handle delete image dari referensi
    public function handleDeleteByReference($idReferensi, string $type, string $context)
    {
        $foto = $this->repository->getByTypeandReferenceId($type, $idReferensi, $context);

        if (!$foto) {
            throw new Exception('Foto tidak ditemukan');
        }

        // Delete file dari storage
        if ($foto->path) {
            UploadHelper::deleteFile($foto->path);
        }

        // Delete record dari database
        $this->repository->delete($foto->id);
    }
}