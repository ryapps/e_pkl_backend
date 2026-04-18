<?php

namespace App\Http\Handlers;

use App\Helpers\GenerateCodeHelper;
use App\Helpers\SendNotificationHelper;
use App\Http\Resources\AcceptanceNotificationResource;
use App\Http\Resources\DataSuratApproveMagangMappingResource;
use App\Http\Resources\RejectionNotificationResource;
use App\Interfaces\MagangInterface;
use App\Interfaces\UserInterface;
use App\Repositories\PesertaRepository;
use App\Services\SuratService;

class MagangHandler
{
    public function __construct(
        private MagangInterface $MagangInterface,
        private UserInterface $userInterface,
        private SuratService $suratService,
        private PesertaRepository $pesertaInterface
    ) {}

    /**
     * Update id_cabang_aktif user dengan aman
     */
    private function safeUpdateUserCabang($magang)
    {
        if ($magang->peserta?->user && $magang->lowongan) {
            $this->userInterface->update(
                $magang->peserta->user->id,
                ['id_cabang_aktif' => $magang->lowongan->id_cabang]
            );
        }
    }

    public function approveMany(array $ids, string $status)
    {
        $results = [];
        $approvedPeserta = [];

        foreach ($ids as $id) {
            $magang = $this->MagangInterface->find($id);

            if (!$magang) {
                $results[] = ['id' => $id, 'status' => 'gagal', 'alasan' => 'Data tidak ditemukan'];
                continue;
            }

            if (!in_array($status, ['diterima', 'ditolak'])) {
                $results[] = ['id' => $id, 'status' => 'gagal', 'alasan' => 'Status tidak valid'];
                continue;
            }

            if ($magang->status === $status) {
                $results[] = ['id' => $id, 'status' => 'gagal', 'alasan' => 'Status sudah sesuai'];
                continue;
            }

            $magang->status = $status;
            $magang->id_divisi = $magang->lowongan?->id_divisi;
            $magang->save();

            if ($status === 'diterima') {
                $approvedPeserta = $magang;
            }

            // Update user cabang dengan aman
            $this->safeUpdateUserCabang($magang);

            if ($status === 'ditolak') {
                $magang->delete();
            }

            $results[] = ['id' => $id, 'status' => 'sukses'];
        }

        if (!empty($approvedPeserta)) {
            $dataSurat = (new DataSuratApproveMagangMappingResource($approvedPeserta))->resolve();
            $dataSurat['no_surat'] = GenerateCodeHelper::generateNumericCode();
            $this->suratService->createSurat($dataSurat, 'penerimaan');
        }

        return $results;
    }

    public function approvalMagang(string $id, array $data)
    {
        $magang = $this->MagangInterface->find($id);

        if (!$magang) {
            throw new \InvalidArgumentException('Magang tidak ditemukan');
        }

        if (!in_array($data['status'], ['diterima', 'ditolak'])) {
            throw new \InvalidArgumentException('Status tidak valid');
        }

        if ($magang->status == $data['status']) {
            throw new \RuntimeException('Status sudah sesuai');
        }

        $lowongan = $magang->lowongan;

        if (!$lowongan) {
            throw new \InvalidArgumentException('Lowongan tidak ditemukan');
        }

        if ($data['status'] === 'diterima') {

        $countDiterima = $this->MagangInterface
            ->countDiterimaByLowongan($lowongan->id);

        if ($countDiterima >= $lowongan->max_kuota) {
            throw new \Exception('KUOTA_PENUH', 403);
        }
     }

        $payload = [
        'status' => $data['status'],
        'status_magang' => $lowongan->status_magang,
        'id_perusahaan' => $data['status'] === 'diterima'
            ? $lowongan->id_perusahaan
            : null,
        'nama' => $lowongan->nama,
        'id_divisi' => $data['status'] === 'diterima'
            ? $lowongan->id_divisi
            : null
    ];

        $magang = $this->MagangInterface->updateStatus($id, $payload);

        if ($data['status'] == 'ditolak') {
            if ($magang->peserta?->user) {
                SendNotificationHelper::sendRejectionNotification($magang->peserta->user, $magang);
            }
            
            return [
            'magang' => $magang,
            'message' => 'Berhasil menolak magang'
            ];
        } 

            if ($magang->peserta) {
            $this->pesertaInterface->update($magang->peserta->id, [
              'id_perusahaan' => $lowongan->id_perusahaan,
              'id_cabang' => $lowongan->id_cabang
            ]);
            }

            if ($lowongan->id_cabang) {
                // update user cabang aman
                $this->safeUpdateUserCabang($magang);
            }

            $dataSurat = (new DataSuratApproveMagangMappingResource($magang))->resolve();
            $dataSurat['no_surat'] = GenerateCodeHelper::generateNumericCode();
            $dataSurat = $this->suratService->createSurat($dataSurat, 'penerimaan');

            // kirim email hanya jika user ada
            if ($magang->peserta?->user) {
                SendNotificationHelper::sendAcceptanceNotification($magang->peserta->user, $magang, $dataSurat);
            }

        return [
            'magang' => $magang,
            'message' => 'Berhasil menyetujui magang',
        ];
    }
}
