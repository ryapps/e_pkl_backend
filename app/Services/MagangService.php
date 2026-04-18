<?php

namespace App\Services;

use App\Models\Peserta;
use Illuminate\Support\Carbon;
use App\Interfaces\UserInterface;
use App\Interfaces\RouteInterface;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MagangInterface;
use App\Interfaces\MentorInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Interfaces\LowonganInterface;
use App\Mail\InternshipAcceptedEmail;
use App\Mail\InternshipRejectedEmail;
use Illuminate\Support\Facades\Cache;
use App\Mail\RegistrationSuccessEmail;

class MagangService
{
    private MagangInterface $MagangInterface;
    private FotoService $foto;
    private SuratService $suratService;
    private UserInterface $userInterface;
    private MentorInterface $mentorInterface;
    private RouteInterface $routeInterface;
    private LowonganInterface $lowonganInterface;
    public function __construct(
        MagangInterface $MagangInterface,
        FotoService $foto,
        UserInterface $userInterface,
        SuratService $suratService,
        MentorInterface $mentorInterface,
        RouteInterface $routeInterface,
        LowonganInterface $lowonganInterface
    ) {
        $this->MagangInterface = $MagangInterface;
        $this->foto = $foto;
        $this->userInterface = $userInterface;
        $this->suratService = $suratService;
        $this->mentorInterface = $mentorInterface;
        $this->routeInterface = $routeInterface;
        $this->lowonganInterface = $lowonganInterface;
    }

    public function getAllPesertaMagang()
    {
        $id = auth('sanctum')->user()->id_cabang_aktif;
        $cacheKey = 'magang_cabang_' . $id;

        return Cache::remember($cacheKey, 3600, function () use ($id) {
            return $this->MagangInterface->getAll($id);
        });
    }

    public function getMagangbyId($id)
    {
        $cacheKey = 'magang_detail_' . $id;

        return Cache::remember($cacheKey, 360, function () use ($id) {
            return $this->MagangInterface->find($id);
        });
    }

    public function countPendaftar($lowonganId)
    {
        return $this->MagangInterface->countPendaftar($lowonganId);
    }

    public function applyMagang(array $data)
    {
        $user = auth('sanctum')->user();
        $lowongan = $this->lowonganInterface->find($data['id_lowongan']);
        if (!$user->peserta) {
            throw new \Exception('DATA_DIRI_TIDAK_LENGKAP', 403);
        }

        // if ($this->MagangInterface->alreadyApply($user->peserta->id, $data['id_lowongan'])) {
        //     throw new \Exception('SUDAH_MENGAJUKAN', 403);
        // }

        if(now()->toDateString() < $lowongan->tanggal_mulai ){
           throw new \Exception('LOWONGAN_BELUM_DIBUKA', 403);
        }

        $countDiterima = $this->MagangInterface->countDiterimaByLowongan($lowongan->id);

        if ($countDiterima >= $lowongan->max_kuota) {
           throw new \Exception('KUOTA_PENUH', 403);
        }

        $existingLowongan = $this->MagangInterface->alreadyApplyLowongan($user->peserta->id, $lowongan->id);

        if ($existingLowongan) {

            switch ($existingLowongan->status) {

                case 'menunggu':
                    throw new \Exception('MENUNGGU', 403);

                case 'ditolak':
                    throw new \Exception('DITOLAK', 403);
            }
        }

       $existingMagang = $this->MagangInterface->alreadyApplyMagang($user->peserta->id, $lowongan->id_perusahaan);

        if ($existingMagang) {

            switch ($existingMagang->status) {

                case 'diterima':
                    throw new \Exception('DITERIMA', 403);
            }
        }

        if(!$lowongan->status){
            throw new \Exception('LOWONGAN_SUDAH_DITUTUP', 403);
        }

        if($lowongan->tanggal_selesai < now()->toDateString()){
           throw new \Exception('LOWONGAN_SUDAH_EXPIRED', 403);
        }

        return DB::transaction(function () use ($user, $data, $lowongan) {
            $magang = $this->MagangInterface->create([
                'id_peserta'   => $user->peserta->id,
                'id_cabang' => $lowongan->id_cabang,
                'id_perusahaan' => $lowongan->id_perusahaan,
                'id_lowongan'  => $data['id_lowongan'],
                'mulai'        => $data['mulai'],
                'selesai'      => $data['selesai'],
                'status'       => 'menunggu'
            ]);

            Cache::forget('magang_cabang_' . $user->id_cabang_aktif);

            if (!empty($data['surat_pernyataan_diri'])) {
                $this->foto->updateFoto(
                    $data['surat_pernyataan_diri'],
                    $magang->id,
                    'surat_pernyataan_diri',
                    'magang'
                );
            }

            $lowongan = $this->lowonganInterface->find($data['id_lowongan']);

            $namaTempat = $lowongan->cabang ? $lowongan->cabang->nama : $lowongan->perusahaan->nama;

            return [
                'magang' => $magang,
                'dataMagang' => [
                    'perusahaan' => $namaTempat,
                    'divisi'     => $lowongan->divisi->nama,
                ]
            ];
        });
    }

    public function approvalMagang(int $id, array $data)
    {
        DB::beginTransaction();

        try {
            $magang = $this->MagangInterface->find($id);

            if (!in_array($data['status'], ['diterima', 'ditolak'])) {
                throw new \InvalidArgumentException('Status tidak valid');
            }

            if ($magang->status == $data['status']) {
                throw new \RuntimeException('Status sudah sesuai');
            }

            $magang->status = $data['status'];
            $magang->id_divisi = $magang->lowongan->id_divisi;
            $magang->save();

            // clear cache
            $cacheKeys = [
                'magang_cabang_' . auth('sanctum')->user()->id_cabang_aktif,
                'peserta_cabang_' . auth('sanctum')->user()->id_cabang_aktif,
                'magang_detail_' . $id
            ];
            array_map(fn($key) => Cache::forget($key), $cacheKeys);

            $dataSurat = [
                'id_peserta'     => $magang->peserta->id,
                'id_cabang'      => $magang->lowongan->cabang->id,
                'id_perusahaan'  => $magang->lowongan->perusahaan->id,
                'sekolah'        => $magang->peserta->sekolah,
                'tanggal_mulai'  => $magang->mulai,
                'tanggal_selesai' => $magang->selesai,
                'peserta'        => $magang->peserta->user->nama,
                'no_identitas'   => $magang->peserta->nomor_identitas,
                'no_surat'       => $data['no_surat']
            ];

            if ($data['status'] == 'ditolak') {
                $this->sendRejectionNotification($magang->peserta->user, $magang);
                $magang->delete();
                $message = 'Berhasil menolak magang';
            } else {
                $message = 'Berhasil menyetujui magang';
                $this->userInterface->update(
                    $magang->peserta->user->id,
                    ['id_cabang_aktif' => $magang->lowongan->id_cabang]
                );
                $dataSurat = $this->suratService->createSurat($dataSurat, 'penerimaan');
                $this->sendAcceptanceNotification($magang->peserta->user, $magang, $dataSurat);
            }

            DB::commit();

            return [
                'magang'  => $magang,
                'message' => $message,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing approval: ' . $e->getMessage());
            throw $e;
        }
    }

    public function approveMany(array $ids, string $status, string $noSurat)
    {
        DB::beginTransaction();

        try {
            $results = [];
            $approvedPeserta = [];

            foreach ($ids as $id) {
                $magang = $this->MagangInterface->find($id);

                if (!$magang) {
                    $results[] = [
                        'id' => $id,
                        'status' => 'gagal',
                        'alasan' => 'Data tidak ditemukan'
                    ];
                    continue;
                }

                if (!in_array($status, ['diterima', 'ditolak'])) {
                    $results[] = [
                        'id' => $id,
                        'status' => 'gagal',
                        'alasan' => 'Status tidak valid'
                    ];
                    continue;
                }

                if ($magang->status === $status) {
                    $results[] = [
                        'id' => $id,
                        'status' => 'gagal',
                        'alasan' => 'Status sudah sesuai'
                    ];
                    continue;
                }

                $magang->status = $status;
                $magang->id_divisi = $magang->lowongan->id_divisi;
                $magang->save();

                if ($status === 'diterima') {
                    $approvedPeserta[] = $magang->peserta;
                }

                // clear cache
                $cacheKeys = [
                    'magang_cabang_' . auth('sanctum')->user()->id_cabang_aktif,
                    'peserta_cabang_' . auth('sanctum')->user()->id_cabang_aktif,
                    'magang_detail_' . $id
                ];
                array_map(fn($key) => Cache::forget($key), $cacheKeys);

                $id_peserta = $magang->peserta->user->id;
                $this->userInterface->update($id_peserta, [
                    'id_cabang_aktif' => $magang->lowongan->id_cabang
                ]);

                if ($status === 'ditolak') {
                    $magang->delete();
                }

                $results[] = ['id' => $id, 'status' => 'sukses'];
            }

            if (!empty($approvedPeserta)) {
                $dataSurat = [
                    'no_surat'        => $noSurat,
                    'peserta'         => $approvedPeserta,
                    'sekolah'         => $approvedPeserta[0]->magang->peserta->sekolah,
                    'tanggal_mulai'   => $approvedPeserta[0]->magang->mulai,
                    'tanggal_selesai' => $approvedPeserta[0]->magang->selesai,
                    'id_cabang'       => $approvedPeserta[0]->magang->lowongan->cabang->id,
                    'id_perusahaan'   => $approvedPeserta[0]->magang->lowongan->perusahaan->id,
                ];
                $this->suratService->createSurat($dataSurat, 'penerimaan');
            }

            DB::commit();

            return $results;
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('ApproveMany Error: ' . $e->getMessage(), [
                'code'  => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    public function setMentor($id_mentor, $pesertas, $id_cabang = null)
    {
        // jika id_cabang tidak diberikan, ambil dari auth user
        if (!$id_cabang) {
            $id_cabang = auth('sanctum')->user()->id_cabang_aktif;
        }

        $mentor = $this->mentorInterface->findByIdCabang($id_mentor, $id_cabang);
        if (!$mentor) {
            return ['status' => 'mentor_not_found'];
        }

        $mentorDivisi = $mentor->id_divisi;
        $kategoriPertama = $mentor->divisi->kategori->sortBy('pivot.urutan')->first();

        $invalidPesertas = collect($pesertas)->filter(function ($id_peserta) use ($id_cabang, $mentorDivisi) {
            $peserta = $this->MagangInterface->findByPesertaAndCabang($id_peserta, $id_cabang);
            return !$peserta || $peserta->lowongan->id_divisi !== $mentorDivisi;
        })->values()->all();

        if (count($invalidPesertas) > 0) {
            return [
                'status' => 'invalid_pesertas',
                'invalid_pesertas' => $invalidPesertas
            ];
        }

        foreach ($pesertas as $id_peserta) {
            $this->MagangInterface->updateByPesertaAndCabang($id_peserta, $id_cabang, [
                'id_mentor' => $id_mentor,
                'id_divisi' => $mentorDivisi
            ]);
            
            // hanya mark started jika ada kategori, jika tidak ada tetap update mentor dan divisi
            if ($kategoriPertama) {
                $this->routeInterface->markStarted($id_peserta, $kategoriPertama->id);
            }
        }

        return ['status' => 'success'];
    }

    public function editDivisi(string $idPeserta, array $data, $idCabang = null)
    {
        // jika id_cabang tidak diberikan, ambil dari auth user
        if (!$idCabang) {
            $idCabang = auth('sanctum')->user()->id_cabang_aktif;
        }

        $mentor = $this->mentorInterface->findByIdCabang($data['id_mentor'], $idCabang);
        if (!$mentor) {
            throw new \RuntimeException('Mentor tidak ditemukan di cabang ini');
        }

        $kategoriPertama = $mentor->divisi->kategori->sortBy('pivot.urutan')->first();

        $this->MagangInterface->updateByPesertaAndCabang($idPeserta, $idCabang, [
            'id_divisi' => $data['id_divisi'],
            'id_mentor' => $data['id_mentor'],
        ]);

        // hanya mark started jika ada kategori
        if ($kategoriPertama) {
            $this->routeInterface->markStarted($idPeserta, $kategoriPertama->id);
        }

        return true;
    }


    public function sendRegistrationSuccess($user, $magang)
    {
        $internshipData = [
            'position' => $magang['divisi'],
            'company' => $magang['perusahaan']
        ];

        Mail::to($user->email)->send(new RegistrationSuccessEmail($user, $internshipData));
    }

    private function sendAcceptanceNotification($user, $magang, $pdfPath)
    {
        $internshipData = [
            'company_name' => $magang->lowongan->perusahaan->user->nama,
            'position' => $magang->lowongan->divisi->nama,
            'start_date' => $magang->mulai,
            'end_date' => $magang->selesai,
            'contact_person' => $magang->lowongan->perusahaan->nama_penanggung_jawab,
            'contact_email' => $magang->lowongan->perusahaan->email_penanggung_jawab,
            'contact_phone' => $magang->lowongan->perusahaan->user->telepon,
            'address' => $magang->lowongan->perusahaan->alamat,
            'additional_info' => '-',
        ];

        Mail::to($user->email)->send(new InternshipAcceptedEmail($user, $internshipData, $pdfPath));
    }

    private function sendRejectionNotification($user, $magang)
    {
        $internshipData = [
            'company_name' => $magang->lowongan->perusahaan->user->nama,
            'position' => $magang->divisi->nama,
            'applied_date' => $magang->mulai ?
                Carbon::parse($magang->mulai)->format('d M Y') :
                Carbon::now()->format('d M Y')
        ];

        $rejectionReason = 'Setelah melalui proses seleksi yang ketat, kami memutuskan untuk memilih kandidat lain yang lebih sesuai dengan kebutuhan posisi saat ini.';

        Mail::to($user->email)->send(new InternshipRejectedEmail($user, $internshipData, $rejectionReason));
    }
}
