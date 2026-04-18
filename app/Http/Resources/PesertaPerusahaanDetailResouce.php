<?php

namespace App\Http\Resources;

use App\Helpers\MonthFilterHelper;
use App\Http\Handlers\JurnalHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPerusahaanDetailResouce extends JsonResource
{
    protected $periode;

    public function __construct($resource, $periode = null)
    {
        parent::__construct($resource);
        $this->periode = $periode;
    }


    public function toArray(Request $request): array
    {
        $magang = $this->magang->first();

        return [
            'foto_profile' => $this->foto->firstWhere('type', 'foto_peserta'),
            'name' => $this->nama ?? null,

            'divisi' => $this->divisi?->nama,

            'sekolah' => $this->sekolah ?? null,
            'nisn' => $this->nisn ?? null,
            'email' => $this->user->email ?? null,
            'tempat_tanggal_lahir' =>
                $this->tempat_lahir && $this->tanggal_lahir
                    ? $this->tempat_lahir . ', ' . $this->tanggal_lahir
                    : null,

            'perusahaan' => $this->perusahaan?->nama,
            'penempatan' =>
                $this->perusahaan->provinsi && $this->perusahaan->kota
                    ? $this->perusahaan->provinsi . ', ' . $this->perusahaan->kota
                    : null,
            'cabang' => $this->cabang?->nama,
            
            'rfid' => $this->rfid->rfid_code ?? null,

            'mentor' => $this->mentor?->user?->nama,

            'durasi_magang' => $this->periode,

            'total_absensi' =>
            $this->rekapKehadiran->sum('total_hadir')
                + $this->rekapKehadiran->sum('total_izin')
                + $this->rekapKehadiran->sum('total_alpha'),

            'total_hadir' => $this->rekapKehadiran->sum('total_hadir'),
            'total_izin/sakit' => $this->rekapKehadiran->sum('total_izin'),
            'total_alpa' => $this->rekapKehadiran->sum('total_alpha'),


            'status_surat_peringatan' => $this->SuratPeringatan->first()->status_sp ?? null,

            'punishment' => $this->suratPeringatan?->map(function ($sp) {
                return [
                    'keterangan_punishment' => $sp->keterangan_sp,
                    'tanggal' => $sp->created_at?->format('d-m-Y'),
                ];
            }) ?? [],

            'route_project' => $this->project?->map(function ($project) {
                $today = now()->toDateString();
                $status = $project->selesai && $today <= $project->selesai ? 'on going' : 'selesai';

                return [
                    'nama' => $project->kategoriProyek->nama ?? null,
                    'tanggal_mulai' => $project->mulai,
                    'status' => $status,
                    'tanggal_selesai' => $project->selesai,
                ];
            }) ?? [],

            'statistik_jurnal' => collect(JurnalHandler::statistikJurnal($this->jurnal, $magang))
                ->map(function ($jurnal) {
                    return [
                        'tahun' => $jurnal['tahun'],
                        'bulan' => MonthFilterHelper::format($jurnal['bulan_angka']), // format bulan di resource
                        'mengisi_jurnal' => $jurnal['mengisi_jurnal'],
                        'tidak_mengisi_jurnal' => $jurnal['tidak_mengisi_jurnal'],
                    ];
            }),
        ];
    }
}