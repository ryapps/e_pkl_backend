<?php

namespace App\Services;

use App\Helpers\Api;
use App\Http\Handlers\ExportSuratHandler;
use Exception;
use Illuminate\Support\Carbon;
use App\Interfaces\SuratInterface;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Interfaces\PesertaInterface;
use App\Interfaces\SuratCabangInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SuratService
{
    private SuratInterface $suratInterface;
    private PesertaInterface $pesertaInterface;
    private SuratCabangInterface $suratCabangInterface;
    private const SURAT_PENERIMAAN = 'penerimaan';
    private const SURAT_PERINGATAN = 'peringatan';

    public function __construct(SuratInterface $suratInterface, PesertaInterface $pesertaInterface, SuratCabangInterface $suratCabangInterface)
    {
        $this->suratInterface = $suratInterface;
        $this->suratCabangInterface = $suratCabangInterface;
        $this->pesertaInterface = $pesertaInterface;
    }


    public function getSuratByCabang(?string $jenis = null, bool $withPeserta = true)
    {
        $idCabang = auth('sanctum')->user()->id_cabang_aktif;

        // dd($idCabang);

        try {
            $surat = $this->suratInterface->getAllByCabang($idCabang, $jenis, $withPeserta);

            return Api::response(
                $surat,
                'Daftar surat berhasil diambil'
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving surat: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan dalam pengambilan data surat: ' . $e->getMessage(),
                500
            );
        }
    }

    public function getSuratByPeserta(int $idPeserta, ?string $jenis = null)
    {
        try {
            $surat = $this->suratInterface->getAllByPeserta($idPeserta, $jenis);

            $surat->each(function ($item) {
                $item->download_url = asset('storage/' . $item->file_path);
            });

            return Api::response(
                $surat,
                'Daftar surat peserta berhasil diambil'
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving surat for peserta: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan dalam pengambilan data surat peserta: ' . $e->getMessage(),
                500
            );
        }
    }

    public function getSuratStatsByCabang(int $idCabang)
    {
        try {
            $stats = $this->suratInterface->getStatsByCabang($idCabang);

            return Api::response(
                $stats,
                'Statistik surat berhasil diambil'
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving surat statistics: ' . $e->getMessage());

            return Api::response(
                null,
                'Terjadi kesalahan dalam pengambilan statistik surat: ' . $e->getMessage(),
                500
            );
        }
    }

    public function createSurat(array $data, string $jenis)
    {
        DB::beginTransaction();

        try {
            $isPenerimaan = $jenis === self::SURAT_PENERIMAAN;

            $noSurat = $data['no_surat'];
            $filePath = $this->generateSurat($data, $jenis);

            if (!empty($data['peserta'])) {
                foreach ($data['peserta'] as $peserta) {
                    if (isset($peserta['magang']['id_peserta'])) {
                        $idPeserta = $peserta['magang']['id_peserta'];

                        if ($idPeserta !== null) {
                            Log::info('Membuat surat untuk peserta ID: ' . $idPeserta);
                            $this->suratInterface->create([
                                'id_peserta' => $idPeserta,
                                'id_cabang' => $isPenerimaan ? $data['id_cabang'] : auth('sanctum')->user()->id_cabang_aktif,
                                'keterangan_surat' => $isPenerimaan ? null : $data['keterangan_surat'],
                                'no_surat' => $noSurat,
                                'alasan' => $isPenerimaan ? null : $data['alasan'],
                                'jenis' => $jenis,
                                'file_path' => $filePath
                            ]);
                        } else {
                            Log::error('id_peserta is null for participant');
                        }
                    } else {
                        Log::error('id_peserta is not set for participant');
                    }
                }
            } else {
                $this->suratInterface->create([
                    'id_peserta' => $data['id_peserta'],
                    'id_cabang' => $isPenerimaan ? $data['id_cabang'] : auth('sanctum')->user()->id_cabang_aktif,
                    'keterangan_surat' => $isPenerimaan ? null : $data['keterangan_surat'],
                    'no_surat' => $noSurat,
                    'alasan' => $isPenerimaan ? null : $data['alasan'],
                    'jenis' => $jenis,
                    'file_path' => $filePath
                ]);
            }

            DB::commit();

            $message = $isPenerimaan
                ? 'Surat Penerimaan berhasil dibuat'
                : 'Surat Peringatan berhasil dibuat';

            Log::info('Berhasil membuat Surat: ' . $message);
            return $filePath;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating surat: ' . $e->getMessage());
        }
    }

    private function generateSurat(array $data, string $jenis): string
    {
        if ($jenis === self::SURAT_PENERIMAAN) {
            $noSurat = $this->generateNomorSurat('PKL/HMTI', $jenis);
            $data['no_surat'] = $noSurat;
            return $this->generateSuratPenerimaan($data, $noSurat);
        } else {
            $noSurat = $this->generateNomorSurat('SP/HMTI', $jenis);
            $data['no_surat'] = $noSurat;
            return $this->generateSuratPeringatan($data, $noSurat);
        }
    }

    private function generateSuratPenerimaan(array $data, $noSurat): string
    {
        $perusahaan = auth('sanctum')->user()->perusahaan;
        $logoPath = $perusahaan->foto
            ->where('type', 'profile')
            ->pluck('path')
            ->first();

        $data['logo'] = public_path('storage/' . $logoPath);
        $data['perusahaan'] = $perusahaan->user->nama;
        $data['alamat_perusahaan'] = $perusahaan->alamat;
        $data['telepon_perusahaan'] = $perusahaan->user->telepon;
        $data['email_perusahaan'] = $perusahaan->user->email;
        $data['website_perusahaan'] = $perusahaan->website;
        $data['penanggung_jawab'] = $perusahaan->nama_penanggung_jawab;
        $data['jabatan_pj'] = $perusahaan->jabatan_penanggung_jawab;
        $sekolah = $data['sekolah'];
        $tanggal = Carbon::now()->locale('id')->isoFormat('D MMMM YYYY');

        Log::info('data di generate surat : ', $data);

        $fileName = "surat-penerimaan-{$sekolah}-{$tanggal}.pdf";
        $filePath = self::SURAT_PENERIMAAN . '/' . $fileName;

        $pdf = PDF::loadView('surat.penerimaan', $data)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }

    private function generateSuratPeringatan(array $data, $noSurat): string
    {
        $perusahaan = Auth::user();
        $peserta = $this->pesertaInterface->find($data['id_peserta']);

        $dataSurat = [
            'logo' => public_path('storage/' . $perusahaan->perusahaan->foto->where('type', 'profile')->pluck('path')->first()),
            'nama' => $peserta->user->nama,
            'perusahaan' => $perusahaan->nama,
            'alamat_perusahaan' => $perusahaan->perusahaan->alamat,
            'no_telepon' => $perusahaan->telepon,
            'keterangan_surat' => $data['keterangan_surat'],
            'alasan' => $data['alasan'],
            'email' => $perusahaan->email,
            'website' => $perusahaan->perusahaan->website,
            'no_surat' => $data['no_surat'],
            'sekolah' => $peserta->sekolah,
            'nama_penanggung_jawab' => $perusahaan->perusahaan->nama_penanggung_jawab,
            'jabatan_penanggung_jawab' => $perusahaan->perusahaan->jabatan_penanggung_jawab,
            'bulan' => Carbon::now()->locale('id')->isoFormat('MMMM'),
            'tahun' => Carbon::now()->locale('id')->isoFormat('YYYY'),
            'tanggal' => Carbon::now()->locale('id')->isoFormat('D MMMM YYYY')
        ];

        $fileName = "surat-peringatan-{$data['id_peserta']}-{$dataSurat['nama']}-{$data['keterangan_surat']}.pdf";
        $filePath = self::SURAT_PERINGATAN . '/' . $fileName;

        $pdf = PDF::loadView('surat.peringatan', $dataSurat)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true)
            ->download();

        Storage::disk('public')->put($filePath, $pdf);

        return $filePath;
    }

    public function editSuratPeringatan(int $idSurat, array $data)
    {
        DB::beginTransaction();
        try {
            $surat = $this->suratInterface->find($idSurat);


            if (!$surat) {
                return Api::response(
                    null,
                    'Surat tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            if (Storage::disk('public')->exists($surat->file_path)) {
                Storage::disk('public')->delete($surat->file_path);
            }

            $filePath = $this->generateSuratPeringatan($data, $surat);

            $surat->update([
                'keterangan_surat' => $data['keterangan_surat'],
                'alasan' => $data['alasan'],
                'file_path' => $filePath,
            ]);

            DB::commit();

            return Api::response(
                null,
                'Surat Peringatan berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating surat: ' . $e->getMessage());
            return Api::response(
                null,
                'Terjadi kesalahan dalam pengeditan surat: ' . $e->getMessage(),
                500
            );
        }
    }

    private function generateNomorSurat($kodeSurat, $jenis = 'penerimaan')
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        $romanNumerals = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];

        $monthInRoman = $romanNumerals[$currentMonth];

        $lastNumber = DB::table('surat')
            ->where('jenis', $jenis)
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->count();  // Gunakan count untuk menghitung jumlah surat bulan ini

        $nextNumber = $lastNumber + 1;  // Angka berikutnya adalah jumlah surat + 1

        $formattedNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $suratNumber = "{$formattedNumber}/{$kodeSurat}/{$monthInRoman}/{$currentYear}";

        return $suratNumber;
    }
}
