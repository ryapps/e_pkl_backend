<?php

namespace App\Http\Resources;

use App\Helpers\PaginationHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JurnalByDetailPesertaCabang extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->resource->map(function ($jurnal) {
                return [
                    'no'        => $jurnal->id,
                    'tanggal'   => $jurnal->tanggal,
                    'judul'     => $jurnal->judul,
                    'bukti'     => $jurnal->bukti
                        ?  asset('storage/' . $jurnal->bukti) : null,
                    'deskripsi' => $jurnal->deskripsi,
                ];
            }),
        ];
    }
}
