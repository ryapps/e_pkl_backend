<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailApprovalDaftarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'foto_profile' => $this->peserta->foto->where('type', 'foto_peserta')->first(),
            'email' => $this->peserta->user->email,
            'status' => $this->status,
            'nama' => $this->peserta->user->nama, 
            'alamat' => $this->peserta?->alamat,
            'jenis_kelamin' => $this->peserta?->jenis_kelamin,
            'telepon' => $this->peserta->user->telepon,
            'tempat_lahir'  => $this->peserta?->tempat_lahir,
            'tanggal_lahir' => $this->peserta?->tanggal_lahir,
            'sekolah' => $this->peserta->sekolah, 
            'jurusan' => $this->peserta->jurusan, 
            'nisn' => $this->peserta->nisn,
            'lowongan' => $this->lowongan->nama,
            'mulai'   => $this->mulai,
            'selesai' => $this->selesai,
            'berkas_pendaftaran'  =>  $this->foto->map(function($foto){
                return [
                    'type' => $foto->type,
                    'path' => asset('storage/' . $foto->path),
                ];
            })->toArray(),
            'cv'  =>  $this->foto->map(function($foto){
                return [
                    'type' => $foto->type,
                    'path' => asset('storage/' . $foto->path),
                ];
            })->toArray(),
        ];
    }
}
