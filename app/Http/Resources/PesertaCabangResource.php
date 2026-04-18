<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaCabangResource extends JsonResource
{
    public function toArray($request)
    {
        $magang = $this->magang->first();
        // dd($magang, $magang->divisi);

        // Status magang berdasarkan tanggal
        $statusMagang = null;

        if ($magang) {
            $today = now()->toDateString();

            // ALUMNI
            if ($magang->selesai && $magang->selesai < $today) {
                $statusMagang = 'alumni';
            }
            // AKTIF (termasuk yang belum mulai)
            else {
                $statusMagang = 'aktif';
            }
        }

        return [
            'peserta' => $magang->peserta,
            'email' => $this->user->email,
            // 'tanggal_berakhir_magang'         => $magang->selesai?->format('d-m-Y') ?? null,
            //'tanggal_berakhir_magang'         => $magang->selesai ?? null,
            'status_magang' => $statusMagang,
            'sistem_magang' => $magang->status_magang,
            'waktu_magang' => $magang?->mulai && $magang?->selesai
                ? $magang->mulai . ' - ' . $magang->selesai
                : null,
            'sekolah' => $this->sekolah,
            'divisi' => $this->divisi
        ];
    }
}
