<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratPenerimaanResource extends JsonResource
{
    //Counter untuk nomor urut export (mulai dari 1000)
    private static $counter = 1000;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     // Tambah nomor urut tiap item
    //     self::$counter++;

    //     // Ambil data magang peserta 
    //     $magang = $this->peserta?->magang?->first();

    //     return [
    //         'number' => self::$counter,
    //         'nama' => $this->peserta?->user?->nama ?? '-',
    //         'jurusan' => $this->peserta?->jurusan ?? '-',
    //         'nomor_surat' => $this->no_surat ?? '-',
    //         'selesai_magang' => $this->peserta?->magang?->first()?->selesai ?? '-',
    //     ];
    // }

    public function toArray(Request $request): array
    {
        return [
            'id_surat' => $this->id,
            'nama' => $this->nama,
            'jurusan' => $this->jurusan,
            'nomer_surat' => $this->nomer_surat,
            'pendidikan'=>$this->pendidikan,
            'selesai_magang' => $this->selesai_magang,
        ];
    }
    // public function suratAdmin(Request $request): array
    // {
    //     return parent::toArray($request);
    // }
}
