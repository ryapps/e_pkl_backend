<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailSuratPeringatanPerusahaanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // kop surat
            'kop' => [
                'foto' => asset('images/logo.png'),
                'nama' => $this->perusahaan?->nama,
                'bidang_usaha' => $this->perusahaan?->bidang_usaha,
                'alamat' => $this->perusahaan?->alamat,
                'telepon' => $this->perusahaan?->telepon,
                'website' => $this->perusahaan?->website,
            ],

            // data SP
            'sp' => [
                'nomor_surat'   => $this->nomor_surat,
                'nama'          => $this->peserta->nama,
                'sekolah'       => $this->peserta->sekolah,
                'keterangan_sp' => $this->keterangan_sp,
                'isi_sp'        => $this->isi_sp,
                'status_sp'     => $this->status_sp,
                'timestamp'     => $this->created_at?->toDateTimeString(),
            ]
        ];
    }
}
