<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\RfidInterface;
use App\Interfaces\RfidPerusahaanInterface;
use App\Models\Rfid;
use GuzzleHttp\Psr7\Query;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RfidRepository implements RfidInterface
{
    public function getAll(): Collection
    {
        // mengambil semua data rfid
        return Rfid::all();
    }

    public function find(mixed $id): ?Rfid
    {
        // mencari data rfid berdasarkan id
        return Rfid::findOrFail($id);
    }

    public function create(array $data): ?Rfid
    {
        // create new rfid
        return Rfid::create([
            'id_peserta' => $data['id_peserta'],
            'rfid_code' => $data['rfid_code'],
        ]);
    }

    public function update(mixed $id, array $data): Model
    {
        // update data rfid berdasarkan id
        $rfid = Rfid::findOrFail($id);
        $rfid->update($data);
        return $rfid;
    }

    public function findByPesertaId(string $idPeserta): ?Rfid
    {
        // mengambil data rfid berdasarkan id peserta
        return Rfid::where('id_peserta', $idPeserta)->first();
    }

    public function getWithFilters(array $filters)
    {
        // Membuat query dasar dengan relasi yang diperlukan
        $query = Rfid::query()
            ->with([
                'peserta_magang',
                'magang',
                'peserta_magang.user',
            ]);

        // mengambil request search lalu unset agar di query filter helper nya tidak terpanggil
        $searchTerm = $filters['search'] ?? '';
        unset($filters['search']);
        
        // unset filter sort_by kalau isinya "nama_peserta"
        if (isset($filters['sort_by']) && $filters['sort_by'] === 'nama_peserta') unset($filters['sort_by']);

        $this->handleSearch($query, $searchTerm);
        $this->handlerDateRange($query, $filters);
        // Menerapkan filter dan sorting menggunakan QueryFilterHelper
        QueryFilterHelper::applyFilters($query, $filters);
        QueryFilterHelper::applySorting($query, $filters, 'rfid.created_at', 'desc');

        // Mengembalikan hasil
        return $query;
    }


    public function findByRfidCode(mixed $rfidCode)
    {
        // mencari data rfid berdasarkan rfid_code
        return Rfid::where('rfid_code', $rfidCode)->first();
    }

    public function delete(mixed $id): Rfid
    {
        // menghapus data rfid berdasarkan id
        $data = Rfid::findOrFail($id);
        $data->delete();
        return $data;
    }


    public function handleSearch($query, $search)
    {
        // jika search kosong, kembalikan query tanpa modifikasi
        if (empty($search)) {
            return $query;
        }

        // mencari berdasarkan rfid_code atau relasi user
        $query->where('rfid_code', 'like', "%{$search}%") // mencari berdasarkan rfid_code
            ->orWhere(function ($q) use ($search) {
                // mencari berdasarkan relasi user
                $q->orWhereRelation('peserta_magang.user', function ($r) use ($search) {
                    $r->whereAny(['nama', 'email'], 'like', "%{$search}%");
                });
            });
    }

    public function handlerDateRange($query, $filters)
    {
        // jika date range kosong, kembalikan query tanpa modifikasi
        if (empty($filters['selesai_from']) && empty($filters['selesai_to'])) {
            return $query;
        }

        // mencari kolom selesai di tabel magang
        $query->whereHas('magang', function ($q) use ($filters) {
            if (!empty($filters['selesai_from'])) {
                $q->where('selesai', '>=', $filters['selesai_from']);
            }
            if (!empty($filters['selesai_to'])) {
                $q->where('selesai', '<=', $filters['selesai_to']);
            }
        });
    }
}
