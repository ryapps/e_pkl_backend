<?php

namespace App\Http\Handlers;

use App\Helpers\Api;
use App\Interfaces\CabangInterface;
use App\Interfaces\UserInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class UpdatePasswordHandler
{
    private UserInterface $userInterface;

    public function __construct(UserInterface $userInterface)
    {
        $this->userInterface = $userInterface;
    }

    public function updatePassword(array $data)
    {
        $userId = Auth::id(); // lebih ringkas
        $user = $this->userInterface->findId($userId);

        if (!$user) {
            throw new \Exception('User tidak ditemukan', Response::HTTP_NOT_FOUND);
        }

        if (!Hash::check($data['old_password'], $user->password)) {
            throw new \Exception('Password lama tidak sesuai', Response::HTTP_UNAUTHORIZED);
        }

        $this->userInterface->update($userId, [
            'password' => Hash::make($data['new_password']),        
        ]);
    }
}