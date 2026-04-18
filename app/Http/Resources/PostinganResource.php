<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostinganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'judul'   => $this->judul,
            'slug'    => $this->slug,
            'konten'   => $this->konten,
            'tanggal' => optional($this->published_at)->toDateString(),
            'tags'    => $this->whenLoaded(
                'tags',
                fn() =>
                $this->tags->pluck('name')->values()
            ),
            'foto_postingan' => $this->foto ? asset('storage/' . $this->foto) : null,
        ];
    }
}
