<?php

namespace App\Services;

use FPDF;
use Carbon\Carbon;
use App\Helpers\Api;
use App\Models\RekapKehadiran;
use Illuminate\Support\Facades\DB;
use App\Interfaces\AbsensiInterface;
use App\Interfaces\JamKantorInterface;
use App\Interfaces\KehadiranInterface;
use App\Interfaces\RekapKehadiranInterface;
use Symfony\Component\HttpFoundation\Response;

class KehadiranService
{
    public const METODE_ONLINE = 'online';
    public const METODE_RFID = 'rfid';

    private JamKantorService $jamKantorService;
    private AbsensiInterface $absensiInterface;
    private KehadiranInterface $kehadiranInterface;
    private RekapKehadiranService $rekapKehadiranService;
    private JamKantorInterface $jamKantorRepository;
    public function __construct(
        JamKantorService $jamKantorService,
        AbsensiInterface $absensiInterface,
        RekapKehadiranService $rekapKehadiranService,
        KehadiranInterface $kehadiranInterface,
        JamKantorInterface $jamKantorRepository
    ) {
        $this->absensiInterface = $absensiInterface;
        $this->jamKantorService = $jamKantorService;
        $this->kehadiranInterface = $kehadiranInterface;
        $this->rekapKehadiranService = $rekapKehadiranService;
        $this->jamKantorRepository = $jamKantorRepository;
    }

    public function getKehadiran()
    {

        $Kehadiran = $this->kehadiranInterface->getAllKehadiran();
        $Absensi = $this->absensiInterface->getAll();

        if (!$Kehadiran) {
            return Api::response(null, 'Kehadiran tidak ditemukan', Response::HTTP_NOT_FOUND);
        }
        $data = [
            'kehadiran' => $Kehadiran,
            'absensi' => $Absensi
        ];

        return Api::response($data, 'Berhasil mengambil semua data kehadiran', Response::HTTP_OK);
    }

    public function simpanKehadiran()
    {
        $user = auth()->user();
        $peserta = $user->peserta;
        $idCabang = $peserta->id_cabang;

        if (!$user) {
            throw new \Exception('User tidak terautentikasi.');
        }

        if (!$peserta) {
            throw new \Exception('Peserta tidak ditemukan.');
        }

        $jamSekarang = Carbon::now('Asia/Jakarta')->format('H:i:s');
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->format('Y-m-d');

        $jamKantor = $this->jamKantorRepository->getJamKantorToday($idCabang);
        if (!$jamKantor) {
            throw new \Exception('Jam kantor untuk hari ini belum diatur.');
        }


        // Cek apakah peserta sedang izin/sakit
        $izin = $this->absensiInterface->checkIzin($peserta->id, $tanggalHariIni);
        if ($izin) {
            throw new \Exception('Anda sudah absen hari ini (izin/sakit).');
        }

        $kehadiranHariIni = $this->kehadiranInterface->findByDate($peserta->id, $tanggalHariIni);
        $kehadiran = null;

        if (!$kehadiranHariIni) {
            // dd($jamSekarang, $jamKantor->awal_masuk, $jamKantor->awal_istirahat);
            // === ABSEN MASUK ===
            if ($jamSekarang >= $jamKantor->awal_masuk && $jamSekarang <= $jamKantor->awal_istirahat) {
                // Cek terlambat
                $terlambat = $jamSekarang > $jamKantor->akhir_masuk;

                $absensi = $this->absensiInterface->create([
                    'id_peserta' => $peserta->id,
                    'tanggal'    => $tanggalHariIni,
                    'status'     => $terlambat ? 'terlambat' : 'hadir',
                ]);

                $kehadiran = $this->kehadiranInterface->create([
                    'id_peserta' => $peserta->id,
                    'id_absensi' => $absensi->id,
                    'tanggal' => $tanggalHariIni,
                    'jam_masuk' => $jamSekarang,
                    'metode' => self::METODE_ONLINE,
                    'status_kehadiran' => $terlambat ? 1 : 0 // 1 = terlambat, 0 = tepat waktu
                ]);

                $this->rekapKehadiranService->updateRekapHarian(
                    $peserta->id,
                    $tanggalHariIni,
                    $terlambat
                );
            } else {
                throw new \Exception('Saat ini bukan waktu yang valid untuk absen masuk.');
            }
        } else {
            if (
                !$kehadiranHariIni->jam_istirahat &&
                $jamSekarang >= $jamKantor->awal_istirahat &&
                $jamSekarang <= $jamKantor->akhir_istirahat
            ) {

                $kehadiran = $this->kehadiranInterface->update(
                    $kehadiranHariIni->id,
                    ['jam_istirahat' => $jamSekarang]
                );
            } elseif (
                !$kehadiranHariIni->jam_istirahat &&
                !$kehadiranHariIni->jam_kembali &&
                $jamSekarang >= $jamKantor->awal_kembali &&
                $jamSekarang <= $jamKantor->akhir_kembali
            ) {

                $kehadiran = $this->kehadiranInterface->update(
                    $kehadiranHariIni->id,
                    ['jam_kembali' => $jamSekarang]
                );
            } elseif (
                !$kehadiranHariIni->jam_pulang &&
                $jamSekarang >= $jamKantor->awal_pulang &&
                $jamSekarang <= $jamKantor->akhir_pulang
            ) {

                $kehadiran = $this->kehadiranInterface->update(
                    $kehadiranHariIni->id,
                    ['jam_pulang' => $jamSekarang]
                );
            } else {
                throw new \Exception('Tidak ada sesi absensi yang valid saat ini.');
            }
        }


        return $kehadiran;
    }

    // ... function lain tetap

    public function cetakAbsensi()
    {
        $user = auth('sanctum')->user();
        $peserta = $user->peserta;

        if (!$peserta) {
            return Api::response(null, 'Peserta tidak ditemukan.', Response::HTTP_FORBIDDEN);
        }

        // Ambil data kehadiran peserta
        $kehadiranList = $this->kehadiranInterface->getAllKehadiran();

        if ($kehadiranList->isEmpty()) {
            return Api::response(null, 'Data kehadiran kosong.', Response::HTTP_NOT_FOUND);
        }


        $pdf = new FPDF();
        $pdf->AddPage();


        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, 'Laporan Kehadiran Peserta', 0, 1, 'C');
        $pdf->Ln(5);


        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 8, 'Nama: ' . $peserta->nama, 0, 1);
        $pdf->Cell(0, 8, 'Tanggal Cetak: ' . date('d-m-Y'), 0, 1);
        $pdf->Ln(5);


        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(40, 10, 'Tanggal', 1);
        $pdf->Cell(30, 10, 'Jam Masuk', 1);
        $pdf->Cell(30, 10, 'Jam Istirahat', 1);
        $pdf->Cell(30, 10, 'Jam Kembali', 1);
        $pdf->Cell(30, 10, 'Jam Pulang', 1);
        $pdf->Cell(30, 10, 'Status', 1);
        $pdf->Ln();


        $pdf->SetFont('Arial', '', 10);
        foreach ($kehadiranList as $k) {
            $pdf->Cell(40, 8, $k->tanggal, 1);
            $pdf->Cell(30, 8, $k->jam_masuk ?? '-', 1);
            $pdf->Cell(30, 8, $k->jam_istirahat ?? '-', 1);
            $pdf->Cell(30, 8, $k->jam_kembali ?? '-', 1);
            $pdf->Cell(30, 8, $k->jam_pulang ?? '-', 1);
            $pdf->Cell(30, 8, $k->status_kehadiran ? 'Terlambat' : 'Tepat Waktu', 1);
            $pdf->Ln();
        }


        return response($pdf->Output('S', 'absensi.pdf'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="absensi.pdf"');
    }
}