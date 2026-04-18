<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Api;
use App\Http\Controllers\Controller;
use App\Http\Handlers\UpdatePasswordHandler;
use App\Http\Requests\NewPasswordRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpFoundation\Response;

class UpdatePasswordController extends Controller
{
    private UpdatePasswordHandler $updatePasswordHandler;

    public function __construct(UpdatePasswordHandler $updatePasswordHandler)
    {
        $this->updatePasswordHandler = $updatePasswordHandler;
    }

    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {

        $data = $request->validated();
        try {
            DB::transaction(function () use($data) {
                $this->updatePasswordHandler->updatePassword($data);
            });

            return Api::response(
                data: null,
                message: 'Password berhasil di perbarui',
                status: 'success',
                statusCode: Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                data: null,
                message: $e->getMessage(),
                status: 'error',
                statusCode: $e->getCode() ?: Response::HTTP_BAD_REQUEST
            );
        }
    }
}