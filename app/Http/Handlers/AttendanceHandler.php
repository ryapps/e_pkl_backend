<?php

namespace App\Http\Handlers;

use Exception;
use Carbon\Carbon;
use App\Helpers\UploadHelper;
use App\Services\AbsensiService;
use Illuminate\Http\UploadedFile;
use App\Http\Handlers\FotoHandler;
use App\Repositories\AttendanceRepository;

class AttendanceHandler
{
    protected $repository;
    protected $fotoHandler;
    protected $absensi;

    public function __construct(AttendanceRepository $repository, AbsensiService $absensi, FotoHandler $fotoHandler)
    {
        $this->repository = $repository;
        $this->fotoHandler = $fotoHandler;
        $this->absensi = $absensi;
    }

    public function getAllPermit(array $filters, int $perPage = 10)
    {
        $user = auth()->user()->id_cabang_aktif;
        return $this->repository->getAllAttendance($filters, $perPage, $user);
    }

    public function permitSaveHandle(array $data)
    {
        $user = auth()->user();

        if (!$user->peserta?->id) {
            throw new Exception('Peserta belum melengkapi profil dahulu');
        }

        $data['id_peserta'] = $user->peserta->id;
        $data['id_cabang'] = $user->peserta->id_cabang;
        $data['status_izin'] = 'menunggu';

        unset($data['bukti']);
        $izin = $this->repository->store($data);

        if (isset($data['bukti']) && $data['bukti'] instanceof UploadedFile) {
            $this->fotoHandler->handleCreate(
                $izin->id,
                $data['bukti'],
                'bukti_izin',
                'attendance',
                'attendance/bukti'
            );
        }

        return $izin;
    }

    public function approveHandle(array $data, mixed $id)
{
    $izin = $this->repository->show($id);

    // Ambil status dengan aman
    $statusIzin = $data['status_izin'] ?? null;

    // Jika status ditolak
    if ($statusIzin === 'ditolak') {
        if (!empty($izin->bukti)) {
            $this->fotoHandler->handleDeleteByReference(
                $izin->id,
                'bukti_izin',
                'attendance'
            );
        }

        $this->repository->delete($id);
        return null;
    }

    // Jika ada status, update
    if ($statusIzin) {
        $this->repository->update($id, ['status_izin' => $statusIzin]);

        if ($statusIzin === 'diterima') {
            $mulai = Carbon::parse($izin->mulai);
            $selesai = Carbon::parse($izin->selesai);

            for ($date = $mulai->copy(); $date->lte($selesai); $date->addDay()) {
                $this->absensi->buatAbsensiDenganRekap($izin->id_peserta, $date, $izin->jenis);
            }
        }
    }

    return $izin;
}

    public function approveManyHandle(array $ids, string $status): array
    {
        $results = [];

        foreach ($ids as $id) {
            $izin = $this->repository->show($id);

            if (!$izin) {
                $results[] = [
                    'id' => $id,
                    'status' => 'gagal',
                    'alasan' => 'Tidak ditemukan'
                ];
                continue;
            }
            if ($user->hasRole('peserta') && $izin->id_peserta !== $user->peserta->id) {
            $results[] = [
                'id' => $id,
                'status' => 'gagal',
                'alasan' => 'Anda tidak memiliki akses untuk izin ini'
            ];
            continue;
        }

            if ($status === 'ditolak') {
                $this->fotoHandler->handleDeleteByReference(
                    $izin->id,
                    'bukti_izin',
                    'attendance'
                );

                $this->repository->delete($id);
                $results[] = [
                    'id' => $id,
                    'status' => 'ditolak'
                ];
                continue;
            }

            $this->repository->update($id, ['status_izin' => $status]);

            $mulai = Carbon::parse($izin->mulai);
            $selesai = Carbon::parse($izin->selesai);

            for ($date = $mulai->copy(); $date->lte($selesai); $date->addDay()) {
                $this->absensi->buatAbsensiDenganRekap($izin->id_peserta, $date, $izin->jenis);
            }

            $results[] = [
                'id' => $id,
                'status' => 'diterima'
            ];
        }

        return $results;
    }
}