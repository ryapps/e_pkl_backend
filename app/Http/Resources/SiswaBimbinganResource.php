<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiswaBimbinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            // 'telepon' => $this->user->telepon,
            'email' => $this->user->email,
            // 'jurusan' => $this->jurusan,
            'sekolah' => $this->sekolah,
            // 'nomor_identitas' => $this->nomor_identitas,
            // 'tempat_lahir' => $this->tempat_lahir,
            // 'tanggal_lahir' => $this->tanggal_lahir,
            // 'jenis_kelamin' => $this->jenis_kelamin,
            // 'alamat' => $this->alamat,
            // 'id_divisi' => $this->id_divisi,
            // 'id_mentor' => $this->id_mentor,
            'avatar'=> $this->user->avatar,
        ];
    }
}
