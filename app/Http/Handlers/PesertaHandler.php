<?php

namespace App\Http\Handlers;

use App\Helpers\QueryFilterHelper;
use App\Http\Resources\JurnalProfilePesertaResource;
use App\Http\Resources\PesertaDetailProfileResource;
use App\Http\Resources\PesertaPerusahaanDetailResouce;
use App\Interfaces\PesertaInterface;
use App\Models\Peserta;
use App\Repositories\PesertaRepository;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class PesertaHandler
{
    protected $repo;
    protected $fotoHandler;
    protected $pesertaInterface;

    public function __construct(FotoHandler $fotoHandler, PesertaRepository $repo, PesertaInterface $pesertaInterface)
    {
        $this->repo = $repo;
        $this->pesertaInterface = $pesertaInterface;
        $this->fotoHandler = $fotoHandler;
    }

    /**
     * Format daftar peserta untuk response API
     */
    public function formatDaftarPeserta($data)
    {
        // Cek apakah peserta punya project 
        return collect($data)->map(function ($peserta) {

            // Tentukan staatus progress
            $project = !empty($peserta->project)
                ? $peserta->project
                : null;

            // Jika progress kosong -> dianggap sedang dikerjakan
            if (empty($project)) {
                $progress = '-';
            } else {
                $rawProgress = $peserta->progress;

                // Jika progress kosong -> dianggap sedang dikerjakan
                if (is_null($rawProgress) || $rawProgress === '') {
                    $progress = 'Proses';
                } else {
                    // Progress  100% = selesai
                    $progress = ((int)$rawProgress >= 100) ? 'Selesai' : 'Proses';
                }
            }

            // Hasil ahir data perserta
            return [
                'nomor' => $peserta->nomor_identitas ?? $peserta->id,
                'nama' => $peserta->nama ?? '-',
                'asal_sekolah' => $peserta->sekolah ?? '-',
                'project' => $project ?? 'Belum ada project',
                'progress' => $progress,
                'id' => $peserta->id
            ];
        })->toArray();
    }


    //   Update divisi dan mentor peserta
    public function updateDivisiMentorHandler($id, $data)
    {
        // ambil data peserta magang terbaru
        $peserta = $this->repo->getPesertaWithMagangTerbaru($id);

        if (!$peserta) {
            throw new \Exception("Peserta tidak ditemukan.");
        }

        $magang = $peserta->magangTerbaru;

        if (!$magang) {
            throw new \Exception("Peserta belum memiliki data magang.");
        }

        // update divisi dan mentor
        $this->repo->updateDivisi($magang, $data);

        // handler kembalikan data peserta dengan magang terbaru yang sudah diupdate
        return $peserta->fresh(['magangTerbaru']);
    }


    //   Ambil peserta berdasarkan cabang dengan filter & pagination
    // public function getPesertaByCabang($idCabang, $filters = [], $perPage = 10)
    // {
    //     $query = $this->repo->queryByCabang($idCabang); // repository harus ada method queryByCabang()

    //     if (!empty($filters['status_magang'])) {
    //         $query->where('status_magang', $filters['status_magang']);
    //     }
    //     if (!empty($filters['divisi'])) {
    //         $query->where('id_divisi', $filters['divisi']);
    //     }
    //     if (!empty($filters['sekolah'])) {
    //         $query->where('asal_sekolah', 'like', '%'.$filters['sekolah'].'%');
    //     }
    //     if (!empty($filters['nama'])) {
    //         $query->where('nama', 'like', '%'.$filters['nama'].'%');
    //     }
    //     if (!empty($filters['search'])) {
    //     $search = $filters['search'];
    //     $query->where(function($q) use ($search) {
    //         $q->where('nama', 'like', "%$search%")
    //         ->orWhere('asal_sekolah', 'like', "%$search%")
    //         ->orWhere('nomor_identitas', 'like', "%$search%");
    //     });
    // }


    //     // Sorting
    //     if (!empty($filters['sort_by'])) {
    //         $sort = explode('|', $filters['sort_by']);
    //         $query->orderBy($sort[0], $sort[1] ?? 'asc');
    //     } else {
    //         $query->orderBy('id', 'asc');
    //     }

    //     $paginated = $query->paginate($perPage);

    //     return [
    //         'data' => $this->formatDaftarPeserta($paginated->items()),
    //         'meta' => [
    //             'current_page' => $paginated->currentPage(),
    //             'last_page' => $paginated->lastPage(),
    //             'per_page' => $paginated->perPage(),
    //             'total' => $paginated->total(),
    //         ]
    //     ];
    // }

    /**
     * Ambil detail peserta
     */
    public function getDetailPeserta($id)
    {
        //Ambil 1 peserta dari repository
        $peserta = Peserta::with([
            'user',
            'perusahaan',
            'magang'
        ])->find($id);

        return $peserta;
    }

    // Ambil peserta berdasarkan peprusahaan + filter
    public function getPesertaPerusahaan(array $filters, int $perPage)
    {
        $user = auth()->user();

        $idPerusahaan = $user->perusahaan->id;

        // Delegasikan ke repository
        return $this->repo->getByPerusahaan(
            $idPerusahaan,
            $filters,
            $perPage
        );
    }

    // Ambil detail peserta khusus perusahaan 
    public function getDetailPerusahaan(string $id_peserta)
    {
        // Key cache uni per peserta
        $cacheKey = "peserta_detail_perusahaan_{$id_peserta}";

        return Cache::remember($cacheKey, 3600, function () use ($id_peserta) {
            $peserta = $this->repo->getPesertaWithDetailPerusahaan($id_peserta);

            // Ambil data magang pertama
            $magang = $peserta?->magang?->first();

            // Jika ststus belum diterima -> kosongkan relasi
            if ($magang && $magang->status !== 'diterima') {
                $peserta->setRelation('magang', null);
            }

            return $peserta;
        });
    }
    // getProfileByPesertaId
    public function getProfileByPesertaId($idPeserta, array $filters = [])
    {
        $peserta = $this->pesertaInterface->getDetailProfileByPesertaId($idPeserta);

        if (!$peserta) {
            return null;
        }

        $jurnalPaginate = $this->pesertaInterface
            ->getJurnalByPesertaId($idPeserta, $filters);

        return [
            'peserta'  => new PesertaDetailProfileResource($peserta),
            'jurnal'   => JurnalProfilePesertaResource::collection($jurnalPaginate),
            'paginate' => $jurnalPaginate,
        ];
    }

    public function handleCreate(array $data)
    {
        $user = auth()->user();

        // Update data user terkait (user yang login)
        $userUpdateData = [
            'nama' => $data['nama'] ?? $user->nama,
            'telepon' => $data['telepon'] ?? $user->telepon
        ];

        $user->update($userUpdateData);

        // Prepare data peserta (tanpa profile dulu)
        $dataPeserta = collect($data)->except(['profile', 'cv'])->toArray();
        $dataPeserta['id_user'] = $user->id;

        // Create peserta
        $peserta = $this->repo->create($dataPeserta);

        // Handle upload profile jika ada
        if (isset($data['profile']) && $data['profile'] instanceof UploadedFile) {
            $this->fotoHandler->handleCreate(
                $peserta->id,
                $data['profile'],
                'foto_peserta',
                'peserta',
                'peserta/profile'
            );
        }
        // Handle upload cv jika ada
        if (isset($data['cv']) && $data['cv'] instanceof UploadedFile) {
            $this->fotoHandler->handleCreate(
                $peserta->id,
                $data['cv'],
                'dokumen_peserta',
                'peserta',
                'peserta/cv'
            );
        }

        return $peserta;
    }


    public function handleUpdate(mixed $id, array $data)
    {
        $user = auth()->user();

        // Prepare data peserta (tanpa profile dulu)
        $dataPeserta = collect($data)->except(['profile', 'cv'])->toArray();

        // update peserta
        $peserta = $this->repo->update($id, $dataPeserta);
        
        // Update data user terkait (user yang login)
        $userData = [];
        if (isset($data['nama'])) {
        $userData['nama'] = $data['nama'];
        }

        if (isset($data['telepon'])) {
            $userData['telepon'] = $data['telepon'];
        }

        $user->update($userData);

        // Handle update profile jika ada file baru
        if (isset($data['profile']) && $data['profile'] instanceof UploadedFile) {
            $this->fotoHandler->handleUpdate(
                $peserta->id,
                $data['profile'],
                'foto_peserta',
                'peserta',
                'peserta/profile'
            );
        }

        // Handle update cv jika ada file baru
        if (isset($data['cv']) && $data['cv'] instanceof UploadedFile) {
            $this->fotoHandler->handleUpdate(
                $peserta->id,
                $data['cv'],
                'dokumen_peserta',
                'peserta',
                'peserta/cv'
            );
        }
        
        return $peserta;
    }

    public function handleDelete(mixed $id)
    {
        $peserta = $this->repo->find($id);

        // Hapus profile peserta
        $this->fotoHandler->handleDeleteByReference(
            $peserta->id,
            'foto_peserta',
            'peserta'
        );

        // Hapus cv peserta
        $this->fotoHandler->handleDeleteByReference(
            $peserta->id,
            'dokumen_peserta',
            'peserta'
        );

        // Delete peserta
        $this->repo->delete($id);

        return true;
    }
}
