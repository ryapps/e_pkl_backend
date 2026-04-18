<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'id_peserta'    => $this->peserta->id,
            'id_cabang'     => $this->cabang->id,
            'id_kategori'   => $this->kategori->id,
            'nama_proyek'   =>$this->nama,
            'status'        => $this->status,
            'deskripsi'     => $this->deskripsi,
            'mulai'         => $this->mulai,
            'selesai'       => $this->selesai,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
        ];
    }
}