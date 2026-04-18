<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\NewPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpFoundation\Response;

class PasswordResetController extends Controller
{
    private UserService $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    public function sendOtp(SendOtpRequest $request): JsonResponse
    {
        try {
            $this->UserService->sendOtp($request);

            Log::info('OTP berhasil dikirim', [
                'email' => $request->email,
            ]);

            return Api::response(
                data: null,
                message: 'OTP telah terkirim di email kamu',
                status: 'success',
                statusCode: Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim OTP', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);
            return Api::response(
                data: null,
                message: 'Gagal Mengirim OTP: ' . $e->getMessage(),
                status: 'error',
                statusCode: Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            $isValid = $this->UserService->verifyOtp($request);

            Log::info('Verifikasi OTP', [
                'email' => $request->email,
                'status' => $isValid ? 'valid' : 'invalid',
            ]);

            return Api::response(
                data: null,
                message: $isValid ? 'OTP benar, kamu dapat mengganti password sekarang' : 'OTP salah atau telah kadaluarsa',
                status: $isValid ? 'success' : 'error',
                statusCode: $isValid ? Response::HTTP_OK : Response::HTTP_UNAUTHORIZED
            );
        } catch (\Throwable $e) {
            Log::error('Verifikasi OTP gagal', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);
            return Api::response(
                data: null,
                message: 'Verifikasi OTP gagal: ' . $e->getMessage(),
                status: 'error',
                statusCode: Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function newPassword(NewPasswordRequest $request): JsonResponse
    {
        try {
            // Panggil service
            $isReset = $this->UserService->newPassword($request);

            if ($isReset === 'same_password') {
                Log::warning('User mencoba reset dengan password lama', [
                    'email' => $request->email,
                ]);
                return Api::response(
                    data: null,
                    message: 'Password baru tidak boleh sama dengan password lama',
                    status: 'error',
                    statusCode: Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            Log::info('Reset password', [
                'email' => $request->email,
                'status' => $isReset ? 'success' : 'failed',
            ]);

            return Api::response(
                data: null,
                message: $isReset ? 'Password berhasil diperbarui' : 'OTP salah atau kadaluarsa',
                status: $isReset ? 'success' : 'error',
                statusCode: $isReset ? Response::HTTP_OK : Response::HTTP_UNAUTHORIZED
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim password baru', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);
            return Api::response(
                data: null,
                message: 'Terjadi kesalahan: ' . $e->getMessage(),
                status: 'error',
                statusCode: Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
