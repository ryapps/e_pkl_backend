<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class DetailSuratPeringatanCabangResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            // KOP SURAT
            'kop' => [
                'foto'           =>asset('images/logo.png'),
                'nama'   => $this->cabang?->nama,
                'bidang_usaha'  => $this->cabang?->bidang_usaha,
                'alamat' => $this->cabang?->alamat,
                'telepon' => $this->cabang?->telepon,
                'website' => $this->cabang?->perusahaan?->website,
            ],

            // DATA SP
            'sp' => [
                'nomor_surat'   => $this->nomor_surat,
                'nama'          => $this->peserta->nama,
                'sekolah'       => $this->peserta->sekolah,
                'keterangan_sp' => $this->keterangan_sp,
                'isi_sp'        => $this->isi_sp,
                'status_sp'     => $this->status_sp,
                'timestamp'     => $this->created_at?->toDateTimeString(),
            ],
        ];
    }
}
