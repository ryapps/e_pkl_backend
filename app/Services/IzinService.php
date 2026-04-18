<?php

namespace App\Services;

use Carbon\Carbon;
use App\Interfaces\IzinInterface;
use Illuminate\Support\Facades\DB;
class IzinService
{
    private IzinInterface $izinInterface;
    private FotoService $foto;
    private AbsensiService $absensiService;

    public function __construct(
        IzinInterface $izinInterface,
        FotoService $foto,
        AbsensiService $absensiService,
    ) {
        $this->foto = $foto;
        $this->izinInterface = $izinInterface;
        $this->absensiService = $absensiService;
    }

    public function getIzin($id = null)
    {
        return $id
            ? $this->izinInterface->find($id)
            : $this->izinInterface->getAll();
    }

    public function simpanIzinPeserta(array $data, $user)
    {
        $dataIzin = [
            'id_peserta'   => $user->peserta->id,
            'id_cabang'    => $user->id_cabang_aktif,
            'jenis'        => $data['jenis'],
            'deskripsi'    => $data['deskripsi'],
            'mulai'        => $data['mulai'],
            'selesai'      => $data['selesai'],
            'status_izin'  => 'menunggu',
        ];

        $izin = $this->izinInterface->create($dataIzin);

        if (!empty($data['bukti'])) {
            $this->foto->updateFoto($data['bukti'], $izin->id, 'bukti', 'izin');
        }

        return $izin;
    }

    public function approveIzin(array $data, $id)
    {
        if ($data['status_izin'] === 'ditolak') {
            $this->izinInterface->delete($id);
            return null; // menandakan izin ditolak dan dihapus
        }

        $izin = $this->izinInterface->update($id, [
            'status_izin' => $data['status_izin'],
        ]);

        // Buat absensi otomatis jika izin diterima
        if ($izin && $izin->status_izin === 'diterima') {
            $tanggalMulai = Carbon::parse($izin->mulai);
            $tanggalSelesai = Carbon::parse($izin->selesai);

            for ($date = $tanggalMulai->copy(); $date->lte($tanggalSelesai); $date->addDay()) {
                $this->absensiService->buatAbsensiDenganRekap($izin->id_peserta, $date, $izin->jenis);
            }
        }

        return $izin;
    }

    public function approveManyIzin(array $ids, string $status): array
    {
        DB::beginTransaction();

        try {
            $results = [];

            foreach ($ids as $id) {
                $izin = $this->izinInterface->find($id);

                if (!$izin) {
                    $results[] = ['id' => $id, 'status' => 'gagal', 'alasan' => 'Data tidak ditemukan'];
                    continue;
                }

                if (!in_array($status, ['diterima', 'ditolak'])) {
                    $results[] = ['id' => $id, 'status' => 'gagal', 'alasan' => 'Status tidak valid'];
                    continue;
                }

                if ($status === 'ditolak') {
                    $this->izinInterface->delete($id);
                    $results[] = ['id' => $id, 'status' => 'ditolak dan dihapus'];
                    continue;
                }

                // Status diterima
                $this->izinInterface->update($id, ['status_izin' => $status]);
                $results[] = ['id' => $id, 'status' => 'status diubah menjadi diterima'];

                // Buat absensi otomatis + update rekap
                $tanggalMulai = Carbon::parse($izin->mulai);
                $tanggalSelesai = Carbon::parse($izin->selesai);

                for ($date = $tanggalMulai->copy(); $date->lte($tanggalSelesai); $date->addDay()) {
                    $this->absensiService->buatAbsensiDenganRekap($izin->id_peserta, $date, $izin->jenis);
                }
            }

            DB::commit();
            return $results;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e; // lempar error ke controller
        }
    }
}
