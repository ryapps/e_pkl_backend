<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailMentorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'mentor' => new MentorResource($this['mentor']), // untuk data mentor nya (hanya 1 data)
            'siswa' => SiswaBimbinganResource::collection($this['siswa']), // untuk data siswa nya (banyak data)
        ];
    }
}
