<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaDetailProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,

            // relasi user
            'nama'              => optional($this->user)->nama,
            'email'             => optional($this->user)->email,
            'avatar'            => optional($this->user)->avatar,
            'rfid_code'         => optional($this->rfid)->rfid_code,
            'perusahaan'        => optional($this->cabang->perusahaan->user)->nama,

            'cabang'            => optional($this->cabang)->nama,

            // data peserta
            'nomor_identitas'   => $this->nomor_identitas,
            'sekolah'           => $this->sekolah,
            'mentor'            => optional($this->divisi?->mentor->first()?->user)->nama,



            // relasi magang
            'magang' => [
                'tanggal_masuk' => optional($this->magangTerbaru)->mulai,
                'tanggal_keluar' => optional($this->magangTerbaru)->selesai,
            ],
            // relasi divisi
            'divisi' => optional($this->divisi)->nama,

            // relasi project
            'project' => $this->project->map(function ($project) {
                return [
                    'nama_proyek'   => $project->nama,
                    'deskripsi'     => $project->deskripsi,
                    'kategori'      => optional($project->kategoriProyek)->nama,
                    'status'        => $project->status,
                    'mulai'         => $project->mulai,
                    'selesai'       => $project->selesai,
                ];
            }),
        ];
    }
}
