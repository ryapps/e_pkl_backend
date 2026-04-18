<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AcceptanceNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    $lowongan = $this->lowongan;
    $perusahaan = $lowongan->perusahaan ?? null;
    $user = $perusahaan->user ?? null;
    $divisi = $lowongan->divisi ?? null;

    return [
        'company_name'   => $user->nama ?? '-',
        'position'       => $divisi->nama ?? '-',
        'start_date'     => $this->mulai ?? '-',
        'end_date'       => $this->selesai ?? '-',
        'contact_person' => $perusahaan->nama_penanggung_jawab ?? '-',
        'contact_email'  => $perusahaan->email_penanggung_jawab ?? '-',
        'contact_phone'  => $user->telepon ?? '-',
        'address'        => $perusahaan->alamat ?? '-',
        'additional_info'=> '-',
    ];
}

}
