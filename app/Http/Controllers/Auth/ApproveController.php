<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApproveController extends Controller
{
    private UserService $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    // public function getPendingApprovalUsers(): JsonResponse
    // {
    //     try {
    //         $users = $this->UserService->getUsersPendingApproval();

    //         return Api::response(
    //             ['users' => UserResource::collection($users)],
    //             'Daftar user pending approval berhasil diambil',
    //             Response::HTTP_OK
    //         );
    //     } catch (\Throwable $e) {
    //         return Api::response(
    //             null,
    //             'Terjadi kesalahan saat mengambil data user pending approval: ' . $e->getMessage(),
    //             Response::HTTP_BAD_REQUEST
    //         );
    //     }
    // }


    // public function approve(string $id): JsonResponse
    // {
    //     try {
    //         $approver = Auth::user();
    //         $approverRole = $approver->getRoleNames()->first();

    //         $user = $this->UserService->approveUser($approverRole, $id, $approver->id);

    //         return Api::response(
    //             ['user' => new UserResource($user)],
    //             'User berhasil disetujui',
    //             Response::HTTP_OK
    //         );
    //     } catch (\Throwable $e) {
    //         return Api::response(
    //             null,
    //             'Gagal menyetujui user: ' . $e->getMessage(),
    //             Response::HTTP_BAD_REQUEST
    //         );
    //     }
    // }
}
