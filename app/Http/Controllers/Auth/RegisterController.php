<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends Controller
{
    private UserService $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->UserService->register($request->validated());

            return Api::response([
                'data' => new UserResource($user)
            ], 'Registrasi berhasil', Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            return Api::response(null, 'Registrasi gagal: ' . $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function assignRole(AssignRoleRequest $request, $role): JsonResponse
    {
        try {
            $result = $this->UserService->assignRole($request, $role);
            return Api::response($result, 'Role berhasil diberikan', Response::HTTP_OK);
        } catch (\Throwable $e) {
            return Api::response(null, 'Gagal memberikan role: ' . $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
