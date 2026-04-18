<?php

namespace App\Repositories;

use App\Interfaces\FotoInterface;
use App\Models\Foto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class FotoRepository implements FotoInterface
{

    public function find( $id_referensi)
    {
        return Foto::where('id_referensi', $id_referensi)->get();
    }

    public function create(mixed $id, $type, string $context, $path): ? Foto
    {
        $data = [
            'id_referensi' => $id,
            'type' => $type,
            'context' => $context,
            'path' => $path,
        ];

        return Foto::create($data);
    }

    public function update(mixed $idReferensi, $type, string $context, $path): Foto
    {
        $foto = Foto::where('id_referensi', $idReferensi)->where('type', $type)->where('context', $context)->firstOrFail();
        $foto->update(['path' => $path]);
        return $foto;
    }

    public function delete(string $id): void
    {
        Foto::findOrFail($id)->delete();
    }

    public function getByTypeandReferenceId(string $type, $id_referensi, $context): ?Foto
    {
        $foto = Foto::where('context', $context)->where('id_referensi', $id_referensi)->where('type', $type)->first();
        return $foto;
    }

    public function findFotoLama($id, $type)
    {
        // ambil data foto yang sesuai dengan id referensi dan type
        return Foto::where('id_referensi', $id)->where('type', $type)->first();
    }
}
