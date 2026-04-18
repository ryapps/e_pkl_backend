<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdateDivisiMentorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request)
{
    $magang = $this->magangTerbaru; // relasi magang terbaru
    return [
        'id_peserta' => $this->id,
        'id_divisi'  => $this?->id_divisi,
        'id_mentor'  => $this?->id_mentor,
        'description' => $request->input('description') ?? null,
        'updated_at' => $magang?->updated_at,
    ];
}

}
