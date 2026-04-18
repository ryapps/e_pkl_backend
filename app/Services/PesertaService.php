<?php

namespace App\Services;

use Carbon\Carbon;
use App\Helpers\Api;
use App\Models\User;
use App\Models\Peserta;
use App\Http\Handlers\FotoHandler;
use App\Interfaces\RouteInterface;
use Illuminate\Support\Facades\DB;
use App\Interfaces\PesertaInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\PesertaByDivisiResource;
use App\Http\Resources\PesertabyMentorResource;
use App\Http\Resources\PesertaDivisiRouteResource;
use App\Http\Resources\RouteDetailPesertaResource;
use Illuminate\Http\UploadedFile;

class PesertaService
{
    private PesertaInterface $pesertaInterface;
    private RouteInterface $routeInterface;
    protected $foto;

    public function __construct(PesertaInterface $pesertaInterface, FotoHandler $foto, RouteInterface $routeInterface)
    {
        $this->foto = $foto;
        $this->pesertaInterface = $pesertaInterface;
        $this->routeInterface = $routeInterface;
    }

    public function getPeserta($id = null, $isUpdate = false)
    {
        return $isUpdate
            ? $this->pesertaInterface->find($id)
            : $this->pesertaInterface->getAll();
    }


    public function getPesertaDetail($id_peserta)
    {
        $cacheKey = 'peserta_detail_' . $id_peserta;

        return Cache::remember($cacheKey, 3600, function () use ($id_peserta) {
            $peserta = $this->pesertaInterface->find($id_peserta);

            // Cek apakah status magang diterima
            if ($peserta->magang && $peserta->magang->status !== 'diterima') {
                // kalau belum diterima, jangan tampilkan data magang
                $peserta->setRelation('magang', null);
            }
            $peserta->load(['suratPeringatan']);

            return $peserta;
        });
    }

    public function getPesertaByCabang()
    {
        $cabang = auth('sanctum')->user()->id_cabang_aktif;
        $cacheKey = 'peserta_cabang_' . $cabang;

        return Cache::remember($cacheKey, 360, function () use ($cabang) {
            return $this->pesertaInterface->getByCabang($cabang);
        });
    }

    public function getPesertaByDivisi($id_divisi)
    {
        $data = $this->pesertaInterface->getByDivisi($id_divisi);


        return Api::response(
            PesertaByDivisiResource::collection($data),
            'Peserta sesuai divisi berhasil ditampilkan',
        );
    }

    public function getJurnalPesertaByCabang()
    {
        $cabang = auth('sanctum')->user()->id_cabang_aktif;
        $cacheKey = 'jurnal_cabang_' . $cabang;

        return Cache::remember($cacheKey, 120, function () use ($cabang) {
            return $this->pesertaInterface->getJurnalPeserta($cabang);
        });
    }

    public function getJurnalByPeriode(string $idPeserta, string $startDate, string $endDate)
    {
        $start = Carbon::parse($startDate)->format('Y-m-d');
        $end   = Carbon::parse($endDate)->format('Y-m-d');

        return $this->pesertaInterface->getJurnalByPeriode($idPeserta, $start, $end);
    }

    public function getKehadiranPesertaByCabang()
    {
        $cabang = auth('sanctum')->user()->id_cabang_aktif;
        $cacheKey = 'presensi_cabang' . $cabang;

        return Cache::remember($cacheKey, 120, function () use ($cabang) {
            return $this->pesertaInterface->getKehadiranPeserta($cabang);
        });
    }

    public function markDoneRoute($idPeserta, $idKategoriProyek)
    {
        $this->routeInterface->markFinished($idPeserta, $idKategoriProyek);

        $peserta = $this->pesertaInterface->find($idPeserta);
        if (! $peserta || ! $peserta->magang || ! $peserta->magang->divisi) {
            return [
                'ok' => false,
                'next_kategori' => null,
            ];
        }

        Cache::forget('peserta_detail_' . $idPeserta);

        $kategoriList = $peserta->magang->divisi->kategori->sortBy('pivot.urutan')->values();
        $currentIndex = $kategoriList->search(fn($kategori) => $kategori->id == $idKategoriProyek);
        $nextKategori = $kategoriList->get($currentIndex + 1);

        if ($nextKategori) {
            $this->routeInterface->markStarted($idPeserta, $nextKategori->id);
        }

        return [
            'ok' => true,
            'next_kategori' => $nextKategori,
        ];
    }

    public function getPesertaByProgress()
    {
        $idMentor = auth('sanctum')->user()?->mentor?->id;

        if (! $idMentor) {
            return null;
        }

        return $this->pesertaInterface->getByProgress($idMentor);
    }

    public function getPesertaByProgressPaginated(int $offset = 0, int $limit = 10)
    {
        $idMentor = Auth::user()->mentor->id;

        $data = $this->pesertaInterface->getByProgressPaginated($idMentor, $offset, $limit);
        $total = $this->pesertaInterface->countByProgress($idMentor);

        return [
            'data' => PesertabyMentorResource::collection($data),
            'meta' => [
                'offset' => $offset,
                'limit' => $limit,
                'total' => $total,
            ]
        ];
    }

    public function getDetailProgressByMentor($idPeserta)
    {
        $idMentor = auth('sanctum')->user()?->mentor?->id;

        if (! $idMentor) {
            return null;
        }

        return $this->pesertaInterface->getDetailProgressByMentor($idMentor, $idPeserta);
    }

    public function getDivisiRoute()
{
    $cabangId = auth('sanctum')->user()->id_cabang_aktif;

    $data = $this->pesertaInterface->getDivisiRoute($cabangId);

    // Load relasi yang dibutuhkan, aman dari null
    $data->load(['magang.divisi.kategori', 'route']);

    return PesertaDivisiRouteResource::collection($data);
}


    public function getDetailRoute($route)
    {
        $cabangId = auth('sanctum')->user()->id_cabang_aktif;

        $data = $this->pesertaInterface->getDetailRoute($route, $cabangId);

        return RouteDetailPesertaResource::make($data);
    }

    public function simpanProfilPeserta(User $user, array $data, bool $isUpdate = false, $id = null): Peserta
    {
        return DB::transaction(function () use ($user, $data, $isUpdate, $id) {
            if (!$isUpdate && $user->peserta) {
                throw new \Exception("Anda sudah melengkapi profil");
            }

            $dataPeserta = $this->filterDataPeserta($data);

            $dataPeserta['nama'] = $data['nama'];

            if (!$isUpdate) {
                $dataPeserta['id_user'] = $user->id;
            }

            $peserta = $isUpdate
                ? $this->pesertaInterface->update($id, $dataPeserta)
                : $this->pesertaInterface->create($dataPeserta);

            $peserta->user->update([
                'nama' => $data['nama'] ?? $peserta->user['nama'],
                'telepon' => $data['telepon'] ?? $peserta->user['telepon']
            ]);

            $this->handleUploadFile($data, $peserta->id);

            Cache::forget('peserta_all');
            Cache::forget('peserta_detail_' . $peserta->id);

            DB::commit();

            return $peserta;
        });
    }
    private function filterDataPeserta(array $data): array
    {
        return collect($data)->only([
            'alamat',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'nomor_identitas',
            'sekolah',
            'jurusan'
        ])->toArray();
    }

    private function handleUploadFile(array $data, string $pesertaId): void
    {
        // Upload profile
        if (!empty($data['profile']) && $data['profile'] instanceof \Illuminate\Http\UploadedFile) {
            $this->foto->handleCreate(
                $pesertaId,
                $data['profile'],
                'profile',
                'peserta',
                'peserta/profile'
            );
        }

        // Upload CV
        if (!empty($data['cv']) && $data['cv'] instanceof \Illuminate\Http\UploadedFile) {
            $this->foto->handleCreate(
                $pesertaId,
                $data['cv'],
                'cv',
                'peserta',
                'peserta/cv'
            );
        }
    }


public function updateFotoProfil($file, string $pesertaId): Peserta
{
    DB::beginTransaction();
    try {
        $peserta = $this->pesertaInterface->find($pesertaId);

        if (!$peserta) {
            throw new \Exception("Peserta tidak ditemukan");
        }

        // Pastikan $file adalah UploadedFile
        if (!($file instanceof UploadedFile)) {
            throw new \Exception("File harus berupa upload file yang valid");
        }

        // Perbaiki urutan parameternya
        $this->foto->handleUpdate(
            $peserta->id,
            $file,
            'profile',
            'peserta',
            'peserta/profile'
        );

        $peserta->load('foto');

        Cache::forget('peserta_all');
        Cache::forget('peserta_detail_' . $peserta->id);

        DB::commit();

        return $peserta;
    } catch (\Throwable $th) {
        DB::rollBack();
        throw $th;
    }
}


    public function deletePeserta($id)
    {
        $deleted = $this->pesertaInterface->delete($id);

        if ($deleted) {
            Cache::forget('peserta_detail_' . $id);
            Cache::forget('peserta_all');
        }

        return $deleted;
    }
}
