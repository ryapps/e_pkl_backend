<?php

namespace App\Repositories;

use App\Interfaces\PiketInterface;
use App\Models\Piket;
use App\Models\Peserta;
use App\Models\User;
use App\Repositories\PiketPesertaRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Helpers\QueryFilterHelper;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Collection;

class PiketRepository implements PiketInterface
{
    protected PiketPesertaRepository $piketPesertaRepo;
    public function __construct(PiketPesertaRepository $piketPesertaRepo)
    {
        $this->piketPesertaRepo = $piketPesertaRepo;
    }
    /**
     * Ambil piket perusahaan (dengan id_perusahaan).
     * Perusahaan bisa melihat semua piket level perusahaan yang milik mereka.
     */
    public function getPiketByPerusahaan(string $perusahaanId, array $filters = [], $shift = null): Collection
    {
        $query = Piket::with('peserta.user')
            ->where('id_perusahaan', $perusahaanId) // Filter by perusahaan
            ->whereNull('id_cabang'); // Hanya piket level perusahaan (tanpa cabang)

        if ($shift) {
            $query->where('shift', $shift); // Filter shift
        }

        // Handle relation search separately
        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->whereHas('peserta.user', function ($q) use ($searchTerm) {
                $q->where('nama', 'like', "%{$searchTerm}%");
            });
        }

        // Apply other filters via QueryFilterHelper (excluding search)
        $helperFilters = $filters;
        unset($helperFilters['search']);

        if (!empty($helperFilters)) {
            QueryFilterHelper::applyFilters($query, $helperFilters);
        }

        // Urutkan hari sesuai urutan khusus
        $query->orderByRaw("
        FIELD(hari, 'senin','selasa','rabu','kamis','jumat')
    ");

        return $query->get(); // Ambil seluruh data
    }

    /**
     * Ambil piket cabang tertentu.
     * Cabang hanya bisa melihat piket dari cabang mereka sendiri.
     */
    public function getPiketByCabang(string $cabangId, array $filters = [], $shift = null): Collection
    {
        $query = Piket::with('peserta.user')
            ->where('id_cabang', $cabangId); // Filter cabang

        if ($shift) {
            $query->where('shift', $shift); // Filter shift
        }

        // Handle relation search separately
        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->whereHas('peserta.user', function ($q) use ($searchTerm) {
                $q->where('nama', 'like', "%{$searchTerm}%");
            });
        }

        // Apply other filters via QueryFilterHelper (excluding search)
        $helperFilters = $filters;
        unset($helperFilters['search']);

        if (!empty($helperFilters)) {
            QueryFilterHelper::applyFilters($query, $helperFilters);
        }

        // Urutkan hari sesuai urutan khusus
        $query->orderByRaw("
        FIELD(hari, 'senin','selasa','rabu','kamis','jumat')
    ");

        return $query->get(); // Ambil seluruh data
    }


    public function findById(string $id)
    {
        return Piket::find($id); // Cari piket tanpa error jika null
    }

    public function find(string $id): Piket
    {
        return Piket::findOrFail($id); // Cari piket, error jika tidak ada
    }

    public function cabangExists(string $cabangId): bool
    {
        return Cabang::where('id', $cabangId)->exists(); // Cek keberadaan cabang
    }

    public function create(User $user, array $data): Piket
    {
        // Get perusahaan_id based on user role
        $perusahaanId = null;
        $cabangId = null;

        if ($user->hasRole('perusahaan')) {
            // Perusahaan user: set id_perusahaan, no id_cabang
            if (!$user->perusahaan) {
                throw new HttpException(403, 'User perusahaan tidak valid');
            }
            $perusahaanId = $user->perusahaan->id;

            // Perusahaan role CANNOT specify id_cabang
            if (!empty($data['id_cabang'])) {
                throw new HttpException(403, 'User perusahaan tidak dapat membuat piket dengan cabang spesifik. Gunakan perusahaan cabang untuk itu.');
            }
        } elseif ($user->hasRole('cabang')) {
            // Cabang user: set both id_perusahaan and id_cabang
            if (!$user->cabang) {
                throw new HttpException(403, 'User cabang tidak valid');
            }
            $cabangId = $user->cabang->id;
            $perusahaanId = $user->cabang->perusahaan->id;

            // If id_cabang provided, it must match user's cabang
            if (!empty($data['id_cabang']) && $data['id_cabang'] !== $cabangId) {
                throw new HttpException(403, 'Anda hanya dapat membuat piket untuk cabang Anda sendiri');
            }
        }

        // Validasi peserta (boleh kosong)
        if (!empty($data['peserta'])) {
            foreach ($data['peserta'] as $pesertaId) {
                if (!$this->piketPesertaRepo->pesertaExists($pesertaId)) {
                    throw new NotFoundHttpException("Peserta dengan ID $pesertaId tidak ditemukan");
                }
            }
        }
        // Buat piket baru dengan id_perusahaan yang sudah disiapkan oleh handler
        $piket = Piket::create([
            'id_perusahaan' => $perusahaanId,
            'id_cabang' => $cabangId,
            'shift' => $data['shift'],
            'hari' => $data['hari'],
            'peserta' => $data['peserta'] ?? [],
        ]);

        // Sinkron peserta jika dikirim
        if (!empty($data['peserta'])) {
            $piket->peserta()->sync($data['peserta']);
        }

        return $piket->load('peserta.user'); // Kembalikan beserta relasinya
    }

    public function update(string $id, array $data): Piket
    {
        $piket = Piket::findOrFail($id); // Pastikan data ada

        // Update field yang dikirimkan (jangan ubah id_perusahaan dan id_cabang kecuali perlu)
        $updateData = [];
        if (array_key_exists('shift', $data)) {
            $updateData['shift'] = $data['shift'];
        }
        if (array_key_exists('hari', $data)) {
            $updateData['hari'] = $data['hari'];
        }
        // id_cabang dan id_perusahaan sudah divalidasi oleh handler, jangan ubah via repository

        if (!empty($updateData)) {
            $piket->update($updateData);
        }

        // Sinkron peserta jika key tersedia
        if (array_key_exists('peserta', $data)) {
            $piket->peserta()->sync($data['peserta']);
        }

        return $piket->load('peserta.user'); // Kembalikan dengan relasi
    }

    public function delete(string $id): void
    {
        // Hapus pivot peserta sebelum menghapus piket
        DB::table('piket_peserta')->where('id_piket', $id)->delete();
        Piket::findOrFail($id)->delete(); // Hapus piket
    }

    public function getById(string $id): Piket
    {
        return Piket::with('peserta')->findOrFail($id); // Detail piket + relasi
    }
}
