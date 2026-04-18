<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Api;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    private UserService $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    public function getData(Request $request)
    {
        try {
            $data = $this->UserService->getData($request->user());

            return Api::response(
                data: $data,
                message: 'Data user berhasil diambil',
                status: 'success',
                statusCode: Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            return Api::response(
                data: null,
                message: 'Gagal mengambil data user',
                status: 'error',
                statusCode: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $data['remember_me'] = $data['remember_me'] ?? false;

        try {
            $user = $this->UserService->getUserByEmail($data['email']);

            if (!$user) {
                return Api::response(
                    data: null,
                    message: 'Email belum terdaftar',
                    status: 'error',
                    statusCode: Response::HTTP_NOT_FOUND
                );
            }

            if (!Hash::check($data['password'], $user->password)) {
                return Api::response(
                    data: null,
                    message: 'Password salah',
                    status: 'error',
                    statusCode: Response::HTTP_UNAUTHORIZED
                );
            }

            
            $tokenData = $this->UserService->loginResponse($user, $data['remember_me']);

            return Api::response(
                data: $tokenData,
                message: 'Login berhasil',
                status: 'success',
                statusCode: Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            return Api::response(
                data: null,
                message: 'Terjadi kesalahan pada server',
                status: 'error',
                statusCode: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function logout(Request $request)
    {
        try {
            

            $this->UserService->Logout($request->user());

            return Api::response(
                data: null,
                message: 'Logout berhasil',
                status: 'success',
                statusCode: Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            return Api::response(
                data: null,
                message: 'Gagal logout',
                status: 'error',
                statusCode: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
