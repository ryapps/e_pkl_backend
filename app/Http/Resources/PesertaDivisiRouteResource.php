<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaDivisiRouteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray($request): array
{
    $magang = $this->magangAktif;

    return [
       'route' => RouteDetailPesertaResource::collection($this->route ?? collect()),
'kategori' => $magang?->divisi?->kategori
               ? CategoryResource::collection($magang->divisi->kategori)
               : collect(),

    ];
}


}
