<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\ApprovalHandler;
use App\Http\Resources\ApprovalDaftarResource;
use App\Http\Resources\ApprovalIzinResource;
use App\Http\Resources\DetailApprovalDaftarResource;
use App\Interfaces\ApprovalInterface;
use App\Repositories\ApprovalRepository;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovalController extends Controller
{
    private ApprovalInterface $approvalInterface;
    private ApprovalRepository $approvalRepository;
    protected ApprovalHandler $handler;

    public function __construct(ApprovalInterface $approvalInterface, ApprovalRepository $approvalRepository, ApprovalHandler $handler) 
    {
        $this->approvalInterface = $approvalInterface;
        $this->approvalRepository = $approvalRepository;
        $this->handler = $handler;
    }

    // Fungsi untuk ambil data daftar approval
    public function getDaftarApproval(Request $request)
    {
        $filters = $request->only([
            'search',
            'sort_by',
            'sort_direction',
            'mulai_from',
            'selesai_to',
            'date_from',
            'date_to',
            'status',
            'per_page',
        ]);
        try {
            $data = $this->handler->handleApprovalDaftar($filters);

            return Api::response(
                ApprovalDaftarResource::collection($data),
                'Berhasil mengambil semua daftar approval daftar',
                200,
                PaginateHelper::getPaginate($data)
            );

        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // Fungsi untuk ambil data daftar approval izin
    public function getDaftarApprovalIzin()
    {
        try {
            $data = $this->approvalInterface->getApprovalIzin();

            $message = request()->filled('status')
                ? "Berhasil memfilter status: " . request('status')
                : "Berhasil mengambil semua daftar approval izin";

            if (request()->filled('search')) {
                $message .= " | Pencarian:" . request('search');
            }

            return Api::response(
                ApprovalIzinResource::collection($data),
                $message,
                200,
                PaginateHelper::getPaginate($data)
            );

        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // Fungsi untuk ambil data detail daftar approval lewat id
    public function getDetailDaftar($id)
    {
        try {
            $detail = $this->approvalRepository->getDetailApproval($id);

            return Api::response(
            DetailApprovalDaftarResource::make($detail),
            'Berhasil mengambil detail approval',
        );
        } catch (\Throwable $th) {
            return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}