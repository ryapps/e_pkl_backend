<?php

namespace App\Http\Handlers;

use Carbon\Carbon;
use App\Models\User;
use Carbon\CarbonPeriod;
use App\Helpers\FileHelper;
use Illuminate\Support\Str;
use App\Exports\JurnalExport;
use App\Helpers\UploadHelper;
use Illuminate\Http\UploadedFile;
use App\Interfaces\JurnalInterface;
use App\Http\Requests\JurnalRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Repositories\JurnalRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\HttpException;

class JurnalHandler
{
    private JurnalRepository $repo;
    private JurnalRepository $jurnalRepository;
    private FileHelper $fileHelper;

    public function __construct(JurnalInterface $repo, FileHelper $fileHelper, JurnalRepository $jurnalRepository)
    {
        $this->repo = $repo;
        $this->fileHelper = $fileHelper;
        $this->jurnalRepository = $jurnalRepository;
    }

    // Validasi bahwa user adalah perusahaan atau cabang perusahaan.
    private function ensurePerusahaanOrCabang(User $user)
    {
        if ($user->hasRole('perusahaan')) {
            return $user->perusahaan;
        }
        if ($user->hasRole('cabang')) {
            return $user->cabang->perusahaan;
        }
        throw new HttpException(403, 'User bukan perusahaan atau cabang');
    }
    // Validasi bahwa jurnal tersebut dimiliki oleh perusahaan terkait.
    private function ensureOwned($jurnal, $perusahaanId)
    {
        if ($jurnal->id_perusahaan !== $perusahaanId) {
            throw new HttpException(403, 'Anda tidak memiliki akses ke jurnal ini');
        }
    }

    public function getDetail(User $user, string $id)
    {
        $jurnal = $this->repo->findWithRelations($id);

        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            $this->ensureOwned($jurnal, $perusahaan->id);
            // Check if user has 'perusahaan' role
            if ($user->hasRole('perusahaan')) {
                $perusahaan = $this->ensurePerusahaanOrCabang($user);
                $this->ensureOwned($jurnal, $perusahaan->id);
            }
            // Check if user has 'cabang' role
            elseif ($user->hasRole('cabang')) {
                $cabang = $user->cabang;
                if (!$cabang || !$jurnal->peserta || $jurnal->id_cabang !== $cabang->id) {
                    throw new HttpException(403, 'Anda tidak memiliki akses ke jurnal ini');
                }
            } else {
                throw new HttpException(403, 'User tidak memiliki role yang sesuai');
            }

            return $jurnal;
        } elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            if (!$cabang || !$jurnal->peserta || $jurnal->id_cabang !== $cabang->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses ke jurnal ini');
            }
        } elseif ($user->hasRole('peserta')) {
            if ($jurnal->id_peserta !== $user->peserta->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses ke jurnal ini');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }

        return $jurnal;
    }


    public function simpanJurnal(array $data, $id = null)
    {
        $user = auth('sanctum')->user();

        if (!$user->peserta || !$user->peserta->id) {
            return null;
        }

        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $jurnalHariIni = $this->repo
            ->findByPesertaAndTanggal($user->peserta->id, $tanggalHariIni);
        if ($jurnalHariIni) {
            return 'duplicate';
        }


        $dataJurnal = [
            'id_peserta' => $user->peserta->id,
            'deskripsi' => $data['deskripsi'] ?? null,
            'tanggal' => Carbon::now('Asia/Jakarta'),
            'judul' => $data['judul'] ?? null,
            'id_perusahaan' => $user->peserta->cabang->perusahaan->id ?? $user->peserta->id_perusahaan,
            'id_cabang' => $user->peserta->id_cabang,
        ];

        $jurnal = $this->repo->create($dataJurnal);

        if (!empty($data['bukti']) && $data['bukti'] instanceof UploadedFile) {

            $path = UploadHelper::uploadImage(
                $data['bukti'],
                "jurnal/{$jurnal->id}"
            );

            // Hapus file bukti lama jika ada
            if (!empty($jurnal->bukti) && Storage::disk('public')->exists($jurnal->bukti)) {
                Storage::disk('public')->delete($jurnal->bukti);
            }

            $jurnal->bukti = $path;
            $jurnal->save();
        }

        return $jurnal;
    }

    public function update(User $user, string $jurnalId, array $payload)
    {
        $jurnal = $this->repo->find($jurnalId);

        if (!$jurnal) {
            throw new \Exception('Jurnal tidak ditemukan.');
        }

        if (!$jurnal->created_at->isToday()) {
            throw new \Exception('Batas waktu edit telah berakhir. Anda hanya dapat mengedit jurnal di hari yang sama.');
        }
        
        if ($user->hasRole('perusahaan')) {
            $perusahaan = $this->ensurePerusahaanOrCabang($user);
            $this->ensureOwned($jurnal, $perusahaan->id);
        } elseif ($user->hasRole('cabang')) {
            $cabang = $user->cabang;
            if (!$cabang || !$jurnal->peserta || $jurnal->id_cabang !== $cabang->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk mengupdate jurnal ini');
            }
        } elseif ($user->hasRole('peserta')) {
            if ($jurnal->id_peserta !== $user->peserta->id) {
                throw new HttpException(403, 'Anda tidak memiliki akses untuk mengupdate jurnal ini');
            }
        } else {
            throw new HttpException(403, 'User tidak memiliki role yang sesuai');
        }

        // Upload file bukti jika ada
        if (!empty($payload['bukti']) && $payload['bukti'] instanceof UploadedFile) {
            $path = UploadHelper::uploadImage($payload['bukti'], "jurnal/{$jurnalId}");
            if (!empty($jurnal->bukti) && Storage::disk('public')->exists($jurnal->bukti)) {
                Storage::disk('public')->delete($jurnal->bukti);
            }
            $payload['bukti'] = $path;
        }

        return $this->repo->update($jurnalId, $payload);
    }


    //Logika unuk peserta detail stastitik jurnal perusahaan
    public static function statistikJurnal($jurnalCollection, $magang)
    {
        $tahun = now()->year;

        return collect(range(1, 12))->map(function ($bulan) use ($jurnalCollection, $magang, $tahun) {
            // Tentukan awal dan akhir bulan
            $start = Carbon::create($tahun, $bulan, 1);
            $end = $start->copy()->endOfMonth();

            // Batasi dengan periode magang
            $magangMulai = Carbon::parse($magang->mulai);
            $magangSelesai = Carbon::parse($magang->selesai);

            if ($start < $magangMulai)
                $start = $magangMulai;
            if ($end > $magangSelesai)
                $end = $magangSelesai;

            // Periode semua hari kerja di bulan ini
            $period = CarbonPeriod::create($start, $end);
            $totalHariKerja = collect($period)->filter(fn(Carbon $date) => $date->isWeekday())->count();

            // Sesuaikan aturan kantor: seminggu 5 hari
            $jumlahMinggu = ceil($totalHariKerja / 5);
            $totalHariKerja = $jumlahMinggu * 5;

            // Hitung jumlah jurnal di bulan ini
            $jurnalBulan = $jurnalCollection?->filter(fn($jurnal) => Carbon::parse($jurnal->tanggal)->month == $bulan);

            return [
                'bulan_angka' => $bulan, // simpan angka bulan untuk formatting di resource
                'tahun' => $tahun,
                'mengisi_jurnal' => $jurnalBulan?->count() ?? 0,
                'tidak_mengisi_jurnal' => max(0, $totalHariKerja - ($jurnalBulan?->count() ?? 0)),
            ];
        });
    }

    private function formatData($item)
    {
        static $number = 1;
        return [
            'Nomor'        => $number++,
            'Nama'         => $item->peserta?->user?->nama,
            'Tanggal'      => $item->tanggal,
            'Asal Sekolah'    => $item->peserta->sekolah,
            'Status'       => $item->status_jurnal,
        ];
    }

    public function ExportPDF($filters, $perPage)
    {
        $data = $this->jurnalRepository->getAllJurnal($filters, $perPage)
            ->getCollection()
            ->map(fn($item) => $this->formatData($item));

        return $this->fileHelper->exportPDF('exports.jurnal', ['title' => 'Jurnal', 'data'  => $data,], date('Ymd_His') . '_' . '.pdf');
    }

    public function ExportExcel($filters, $perPage)
    {
        $data = $this->jurnalRepository->getAllJurnal($filters, $perPage)
            ->getCollection()->map(function ($item, $index) {
                $item->number = $index + 1; //agar export hanya mereturn number tidak number++
                return $item;
            });

        return Excel::download(new JurnalExport($data), date('Ymd_His') . '_' . '.xlsx');
    }
}
