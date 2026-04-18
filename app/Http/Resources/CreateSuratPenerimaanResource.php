<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateSuratPenerimaanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_perusahaan' => $this->id_perusahaan,
            'id_cabang' => $this->id_cabang,
            'nama' => $this->nama,
            'jurusan' => $this->jurusan,
            'pendidikan' => $this->pendidikan,
            'nomer_surat' => $this->nomer_surat,
            'selesai_magang' => $this->selesai_magang->toDateString(),
            'created_at' => $this->created_at,
        ];
    }
}
