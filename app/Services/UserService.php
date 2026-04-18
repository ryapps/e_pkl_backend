<?php

namespace App\Services;

use App\Helpers\Api;
use App\Http\Resources\UserResource;
use App\Interfaces\PasswordResetInterface;
use App\Interfaces\UserInterface;
use App\Models\User;
use App\Models\PasswordReset;
use App\Helpers\Enum\RoleEnum;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;


class UserService
{
    private UserInterface $UserInterface;
    private PasswordResetInterface $passwordReset;

    public function __construct(UserInterface $UserInterface, PasswordResetInterface $passwordReset)
    {
        $this->UserInterface = $UserInterface;
        $this->passwordReset = $passwordReset;
    }

    public function getData($user)
    {
        return [
            'user' => new UserResource($user),
            'role' => $user->getRoleNames()->first(),
        ];
    }

    public function register(array $data)
    {
        return $this->UserInterface->create($data);
    }

    public function assignRole($request, $role)
    {
        $user = $this->UserInterface->findId($request->id_user);

        $user->assignRole($role);
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => new UserResource($user),
            'token' => $token,
            'role' => $role
        ];
    }

    public function Login(array $data)
    {
        $user = $this->UserInterface->find($data['email']);

        if (!$user) {
            return null;
        }

        if (!Hash::check($data['password'], $user->password)) {
            return false;
        }

        return $this->loginResponse($user, $data['remember_me']);
    }


    public function loginResponse(User $user, bool $remember): array
    {
        $token = $remember
            ? $user->createToken('auth_token', ['remember'])->plainTextToken
            : $user->createToken('auth_token')->plainTextToken;

        $roleNames = $user->getRoleNames();
        $role = $roleNames->isNotEmpty() ? $roleNames[0] : null;

        return [
            'user' => new UserResource($user),
            'role' => $role,
            'token' => $token
        ];
    }


    public function logout($user)
    {
        $user->currentAccessToken()->delete();
        return true;
    }

    public function deleteUser(int $id)
    {
        $this->UserInterface->delete($id);
        return Api::response(null, 'User deleted successfully', Response::HTTP_OK);
    }

    public function updatePassword(array $data): string
    {
        $userId = Auth::id(); // lebih ringkas
        $user = $this->UserInterface->findId($userId);

        if (!$user) {
            throw new \Exception('User tidak ditemukan', Response::HTTP_NOT_FOUND);
        }

        if (!Hash::check($data['old_password'], $user->password)) {
            throw new \Exception('Password lama tidak sesuai', Response::HTTP_UNAUTHORIZED);
        }

        $this->UserInterface->update($userId, [
            'password' => Hash::make($data['new_password']),        
        ]);

        return 'Password berhasil diperbarui';
    }

    public function handleGoogleCallback(): array
    {
        try {
            $socialiteUser = Socialite::driver('google')->stateless()->user();
        } catch (ClientException $e) {
            Log::error("Google Auth Failed: " . $e->getMessage());
            throw new \Exception("Autentikasi Google gagal");
        }

        $role = request()->query('state');
        $user = $this->UserInterface->find($socialiteUser->getEmail());

        if (!$user) {
            $user = User::create([
                'nama' => $socialiteUser->getName(),
                'email' => $socialiteUser->getEmail(),
                'google_id' => $socialiteUser->getId(),
                'avatar' => $socialiteUser->getAvatar(),
                'email_verified_at' => now()
            ]);

            if (in_array($role, [RoleEnum::PESERTA, RoleEnum::PERUSAHAAN])) {
                $user->assignRole($role);
            }
        } else {
            $user->update([
                'google_id' => $socialiteUser->getId(),
                'avatar' => $socialiteUser->getAvatar()
            ]);

            if ($user->getRoleNames()->isEmpty() && in_array($role, [RoleEnum::PESERTA, RoleEnum::PERUSAHAAN])) {
                $user->assignRole($role);
            }
        }

        $roleName = $user->getRoleNames()->first();

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => new UserResource($user),
            'role' => $roleName,
            'token' => $token,
            'wasRecentlyCreated' => $user->wasRecentlyCreated
        ];
    }

    public function setPassword(User $user, array $data): bool
    {
        if ($user->password) {
            // Password sudah diatur sebelumnya
            return false;
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return true;
    }

    public function sendOtp($request)
    {
        $email = $request->email;

        $otp = rand(1000, 9999);
        $expiresAt = Carbon::now()->addMinutes(5);

        $this->passwordReset->deleteOldOtps($email);

        $this->passwordReset->createOtp([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => $expiresAt,
        ]);

        Mail::raw("Kode OTP kamu untuk reset password adalah: $otp. OTP ini akan kadaluarsa selama 5 menit.", function ($message) use ($email) {
            $message->to($email)->subject('Password Reset OTP');
        });

        return true;
    }

    public function verifyOtp($request): bool
    {
        $user = $this->UserInterface->find($request->email);

        return $this->passwordReset->verifyOtp($request->email, $request->otp);
    }

    public function newPassword($request)
    {
        $otp = $this->passwordReset->findValidOtp($request->email, $request->otp);
        if (!$otp) {
            return false;
        }

        $user = $this->UserInterface->find($request->email);
        if (!$user) {
            return false;
        }


        if (Hash::check($request->new_password, $user->password)) {
            return 'same_password';
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        $this->passwordReset->deleteOldOtps($request->email);

        return true;
    }




    public function getUserByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}
