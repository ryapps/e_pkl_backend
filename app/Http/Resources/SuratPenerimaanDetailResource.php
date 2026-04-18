<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SuratPenerimaanDetailResource extends JsonResource
{
    // public function toArray($request): array
    // {
    //     // Ambil magang pertama peserta
    //     $magang = $this->peserta?->magang?->first();

    //     return [
    //         /** Data Peserta **/
    //         'nama'              => $this->peserta->user->nama ?? 'Belum ada',
    //         'jurusan'           => $magang?->lowongan?->divisi?->nama ?? 'Belum ditentukan',
    //         'nomor_surat'       => $this->no_surat ?? '-',
    //         'selesai_magang'    => $this->peserta?->magang?->first()?->selesai ?? '-',
    //     ];
    // }
    public function toArray($request): array
    {
        // Ambil magang pertama peserta
        $magang = $this->peserta?->magang?->first();


        return [
            'id surat' => $this->id,
            'perusahaan' => $this->whenLoaded('perusahaan', [
                'logo' => asset('storage/' . $this->perusahaan->profil_background),
                'nama' => $this->perusahaan->nama,
                'email_perusahaan' => $this->perusahaan->email_penanggung_jawab,
                'website' => $this->perusahaan->website,
                'alamat_perusahaan' => $this->perusahaan->alamat,
                'kecamatan' => $this->perusahaan->kecamatan,
                'kota' => $this->perusahaan->kota,
                'provinsi' => $this->perusahaan->provinsi,
                'telepon' => $this->perusahaan->telepon,
                'nama_penanggung_jawab' => $this->perusahaan->nama_penanggung_jawab,
                'jabatan_penanggung_jawab' => $this->perusahaan->jabatan_penanggung_jawab,
            ]),
            'nomer_surat' => $this->nomer_surat,
            'pendidikan' => $this->pendidikan,
            'jurusan' => $this->jurusan,
            'nama' => $this->nama,
            'selesai_magang' => $this->selesai_magang,
        ];
    }
}
