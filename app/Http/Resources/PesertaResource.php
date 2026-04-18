<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\MagangRequest;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $magang = $this->magangAktif;

        $response = [
            'id' => $this->id,
            'id_perusahaan' => $this->perusahaan,
            'nama' => $this->user->nama,
            'telepon' => $this->user->telepon,
            'email' => $this->user->email,
            'jurusan' => $this->jurusan,
            'sekolah' => $this->sekolah,
            'nisn' => $this->nisn,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'jenis_kelamin' => $this->jenis_kelamin,
            'alamat' => $this->alamat,
            // 'perusahaan' => $this->perusahaan,
            'waktu_magang' => $magang?->mulai && $magang?->selesai
                ? $magang->mulai . ' - ' . $magang->selesai
                : null,
            'sistem_magang' => $magang?->status_magang,
            'id_divisi' => $this->divisi,
            // 'divisi' => $this->divisi,
            'id_mentor' => $this->id_mentor,
            'project' => $this->magangAktif?->project ?? null,
            'progress' => $this->magangAktif?->progress ? 'Selesai' : 'Proses',
            'route' => RouteDetailPesertaResource::collection($this->route),
            'cabang' => $this->magangAktif?->lowongan?->cabang?->nama,
            'foto_profile' => $this->foto->where('type', 'foto_peserta')->first(),
            'cv' => $this->foto->where('type', 'dokumen_peserta')->first(),
        ];

        if ($this->magangAktif) {
            $response['berkas'] = FotoResource::collection($this->magangAktif->foto);
        }

        $response['surat_peringatan'] = optional($this->suratPeringatan)->map(function ($sp) {
            return [
                'no_surat' => $sp->no_surat,
                'keterangan_surat' => $sp->keterangan_surat,
                'status' => $sp->status,
                'file_path' => asset('storage/' . $sp->file_path),
            ];
        }) ?? collect();

        return $response;
    }
}
