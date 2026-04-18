<?php

namespace App\Http\Handlers;

use Exception;
use App\Helpers\Api;
use App\Models\Peserta;
use App\Interfaces\RfidInterface;
use App\Interfaces\UserInterface;
use App\Helpers\GenerateCodeHelper;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\RfidResource;
use App\Interfaces\PesertaInterface;

use function Symfony\Component\String\u;
use App\Interfaces\RfidPerusahaanInterface;
use function Symfony\Component\Translation\t;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RfidHandler
{
    private RfidInterface $rfidRepository;
    private PesertaInterface $pesertaRepository;
    private UserInterface $userRepository;

    public function __construct(RfidInterface $rfidRepository, PesertaInterface $pesertaRepository, UserInterface $userRepository)
    {
        $this->rfidRepository = $rfidRepository;
        $this->pesertaRepository = $pesertaRepository;
        $this->userRepository = $userRepository;
    }

    public function simpanRfid(array $data)
    {
        // validasi apakah peserta ada
        $peserta = $this->pesertaRepository->find($data['id_peserta']);
        if (!$peserta) {
            throw new NotFoundHttpException('Peserta tidak ditemukan.');
        }
        // cek duplikasi RFID berdasarkan id_peserta
        $existing = $this->rfidRepository->findByPesertaId($data['id_peserta']);

        if ($existing) {
            throw new Exception('Peserta sudah memiliki RFID', 409);
        }
        // generate kode RFID baru
        // $data['rfid_code'] = GenerateCodeHelper::generateNumericCode();
        do {
            $rfidCode = GenerateCodeHelper::generateNumericCode();
            $exists = $this->rfidRepository->findByRfidCode($rfidCode);
        } while ($exists);

        $data['rfid_code'] = $rfidCode;
        // simpan RFID baru
        return $this->rfidRepository->create($data);
    }

    public function getRfid(array $filters, int $perPage = 10)
    {
        // Ambil query builder dari repository
        $query = $this->rfidRepository->getWithFilters($filters);

        // Sorting user jika diperlukan
        if (isset($filters['sort_by']) && $filters['sort_by'] === 'nama_peserta') {
            $query = $this->userRepository->handleSorting($query, $filters, 'rfid.id_peserta');
        }

        return $query->paginate($perPage);
    }
}
