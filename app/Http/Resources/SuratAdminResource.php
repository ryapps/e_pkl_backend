<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\SuratPenerimaan;
use App\Models\SuratPeringatan;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratAdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function suratAdmin(Request $request): array
    // {
    //     return parent::toArray($request);
    // }

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'jenis' => $this->jenis,
            // 'no_surat' => $this->no_surat,
            'id_peserta' => $this->id_peserta,
            'id_cabang' => $this->id_cabang,
            'keterangan_surat' => $this->keterangan_surat,
            'alasan' => $this->alasan,
            'file_path' => $this->file_path,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'detail' => match ($this->jenis) {
                'penerimaan' => $this->penerimaan
                    ? new SuratPenerimaanResource($this->penerimaan)
                    : null,
                'peringatan' => $this->peringatan
                    ? new SuratPeringatanResource($this->peringatan)
                    : null,
                default => null,
            },
        ];
    }
}
