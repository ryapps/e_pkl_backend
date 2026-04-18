<?php

namespace App\Repositories;

use App\Models\Divisi;
use App\Helpers\QueryFilterHelper;
use App\Interfaces\DivisiInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class DivisiRepository implements DivisiInterface
{
    public function __construct(
        protected Divisi $divisi
    ){}
    /**
     * Ambil list divisi
     */

    public function getDivisiPerusahaan($idCabang = null)
{
    $perusahaanId = auth()->user()->perusahaan->id;
    return $this->divisi
        ->where('id_perusahaan', $perusahaanId)
        ->when(
            $idCabang,
            fn($q) => $q->where('id_cabang', $idCabang),
            fn($q) => $q->whereNull('id_cabang')
        )
        ->get();
}

    public function getDivisiCabang()
    {
        $cabangId = auth()->user()->cabang->id;
        return $this->divisi
            ->with(['cabang'])
            ->where('id_cabang', $cabangId)
            ->get();
    }

    public function getAll(): Collection
    {
        $filters = request()->all();
        $user = Auth::user();

        $query = Divisi::query();

        // Batasi data sesuai role
        if ($user->role === 'perusahaan') {
            $query->where('id_cabang', $user->id_cabang);
        }

        $query = QueryFilterHelper::applyFilters($query, $filters, ['nama']);
        $query = QueryFilterHelper::applySorting($query, $filters, 'nama', 'asc');

        return $query->get();
    }

    ///detail divisi kategori
    public function findByIdWithKategori(string $id): ?Divisi
    {
        return Divisi::with('kategori')->find($id);
    }

    /**
     * Detail divisi
     */
    public function findById(string $id): ?Divisi
    {
        return Divisi::find($id);
    }

    /**
     * Create divisi
     */
    public function createWithUser(array $data): Divisi
    {
        unset($data['kategori']); // di-handle di Handler
        // id_perusahaan sudah diisi di handler jika perlu
        return Divisi::create($data);
    }

    /**
     * Update divisi
     */
    public function updateById(string $id, array $data): ?Divisi
    {
        $divisi = Divisi::find($id);
        if (!$divisi) {
            return null;
        }

        unset($data['kategori']);

        $divisi->update($data);

        return $divisi->load('kategori');
    }

    /**
     * Delete divisi
     */
    public function deleteById(string $id): bool
    {
        $divisi = Divisi::find($id);
        if (!$divisi) {
            return false;
        }

        // Ketika divisi sudah dipilih mentor, maka tidak bisa dihapus
        if ($divisi->mentor()->exists()) {
        throw new \Exception('Divisi ini masih digunakan mentor. Pindahkan atau hapus mentor terlebih dulu.');
        }
    
        $divisi->delete();
        return true;
    }
} 
