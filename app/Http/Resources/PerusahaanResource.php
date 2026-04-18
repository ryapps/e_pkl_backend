<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerusahaanResource extends JsonResource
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
            'user' => $this->whenLoaded('user', function () {
                return [
                    'nama' => $this->user->nama,
                    'avatar' => $this->user->avatar
                        ? url($this->user->avatar)
                        : null,
                ];
            }),
            'nama_penanggung_jawab' => $this->nama_penanggung_jawab,
            'nomor_penanggung_jawab' => $this->nomor_penanggung_jawab,
            'jabatan_penanggung_jawab' => $this->jabatan_penanggung_jawab,
            'email_penanggung_jawab' => $this->email_penanggung_jawab,
            'nama_perusahaan' => $this->user->nama,
            'tanggal_berdiri' => $this->tanggal_berdiri,
            'deskripsi' => $this->deskripsi,
            'alamat' => $this->alamat,
            'provinsi' => $this->provinsi,
            'kota' => $this->kota,
            'kecamatan' => $this->kecamatan,
            'kode_pos' => $this->kode_pos,
            'email_perusahaan' => $this->user->email,
            'aktif' => $this->is_active,
            'telepon' => $this->user->telepon,
            'website' => $this->website,
            'legalitas_perusahaan' => $this->legalitas_perusahaan,
            'npwp_perusahaan' => $this->npwp_perusahaan,
            'profil_background' => $this->profil_background,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
