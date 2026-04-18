<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailJadwalPresentasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // ini untuk show(detail)
    public function toArray(Request $request): array
    {
        $presentasi = $this->presentasi;
        return [
            'id' => $this->id,
            'tipe' => $this->tipe,
            'judul' => $this->judul,
            'kuota' => $this->kuota,   
            'tanggal'=> $this->tanggal,
            'waktu_mulai' => $this->waktu_mulai,
            'waktu_selesai' => $this->waktu_selesai,
            'link_zoom' => $this->link_zoom ?? null,
            'lokasi' => $this->lokasi ?? null,
            'peserta' => $this->presentasi ? $this->presentasi->map(function($presentasi){
                $peserta = $presentasi->peserta;
        return [
            'id_peserta' => $peserta?->id,
            'profile' => $peserta?->user?->avatar,
            'status' => $presentasi->status, 
            'nama' => $presentasi->peserta?->nama,
            'route' => $presentasi->peserta?->route?->map(function($r){
                return [
                    'id_route' => $r->id,
                    'nama_kategori_proyek' => $r->kategoriProyek?->nama,
                    'mulai' => $r->mulai,
                    'selesai' => $r->selesai,
                ];
            }),
        ];
    }) : collect(),
            
            // 'peserta' => PesertaResource::make($this->peserta)
            // 'Peserta' => PresentasiPesertaResource::collection(
            //     $this->presentasi->load(['peserta.user', 'peserta.foto', 'kehadiran'])
            // ),
            // 'Peserta' => PresentasiPesertaResource::collection($this->peserta?? collect()),

        ];
    }
}
