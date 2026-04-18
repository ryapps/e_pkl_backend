<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\SetPasswordRequest;
use App\Http\Requests\SocialiteCallbackRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

class GoogleAuthController extends Controller

{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function redirectToGoogle(Request $request): JsonResponse
    {
        try {
            $role = $request->query('role');

            $redirectUrl = Socialite::driver('google')
                ->stateless()
                ->with(['state' => $role])
                ->redirect()
                ->getTargetUrl();

            return response()->json([
                'url' => $redirectUrl,
                'message' => 'Redirect ke Google'
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            Log::error('Gagal generate redirect Google OAuth: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses permintaan redirect.',
                'error' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function handleGoogleCallback(): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        try {
            $result = $this->userService->handleGoogleCallback();

            $query = http_build_query([
                'token' => $result['token'],
                'role' => $result['role'],
                'wasRecentlyCreated' => $result['wasRecentlyCreated'] ? '1' : '0',
                'id' => $result['user']->id,
                'password' => $result['user']->password ? 1 : 0,
            ]);

            $frontendUrl = config('app.frontend_url') . '/auth/google/callback?' . $query;

            // Jika request API (dari Postman/mobile), kembalikan JSON
            if (request()->expectsJson()) {
                return Api::response([
                    'user' => $result['user'],
                    'role' => $result['role'],
                    'token' => $result['token'],
                    'wasRecentlyCreated' => $result['wasRecentlyCreated'],
                ], 'Login Google berhasil');
            }

            // Jika bukan API (dari browser), lakukan redirect
            return redirect($frontendUrl);
        } catch (\Throwable $e) {
            Log::error('Google Callback Error: ' . $e->getMessage());

            if (request()->expectsJson()) {
                return Api::response(null, 'Autentikasi Google gagal: ' . $e->getMessage(), Response::HTTP_UNAUTHORIZED);
            }

            return redirect(config('app.frontend_url') . '/auth/error?message=' . urlencode($e->getMessage()));
        }
    }

    public function setPassword(SetPasswordRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return Api::response(null, 'User tidak ditemukan', Response::HTTP_UNAUTHORIZED);
            }

            $success = $this->userService->setPassword($user, $request->only('password'));

            if (!$success) {
                return Api::response(null, 'Password sudah diatur sebelumnya', Response::HTTP_BAD_REQUEST);
            }

            return Api::response(null, 'Password berhasil disimpan', Response::HTTP_OK);
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal menyimpan password: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
