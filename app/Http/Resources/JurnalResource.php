<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JurnalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    $mengisi = !(
        is_null($this->judul) &&
        is_null($this->deskripsi) &&
        is_null($this->bukti)
    );

    return [
        'id' => $this->id,
        'nama' => $this->peserta->user->nama,
        'sekolah' => $this->peserta->sekolah,
        'tanggal' => $this->tanggal,
        'judul' => $mengisi ? $this->judul : 'Tidak Mengisi Jurnal',
        'bukti' => $this->bukti
            ? asset('storage/' . $this->bukti)
            : null,
        'deskripsi' => $mengisi ? $this->deskripsi : 'Tidak Mengisi Jurnal',
    ];
}

}
