<?php

namespace App\Repositories;

use App\Interfaces\PasswordResetInterface;
use App\Models\PasswordReset;
use Carbon\Carbon;

class PasswordResetRepository implements PasswordResetInterface
{
    public function createOtp(array $data): void
    {
        PasswordReset::create($data);
    }

    public function deleteOldOtps(string $email): void
    {
        // PasswordReset::where(column: 'email', operator: $email)->delete(); // SALAH
        PasswordReset::where('email', $email)->delete(); // BENAR
    }

    public function verifyOtp(string $email, string $otp): bool
    {
        return PasswordReset::where('email', $email)
            ->where('otp', $otp)
            ->where('expires_at', '>', Carbon::now())
            ->exists();
    }

    public function findValidOtp(string $email, string $otp): ?PasswordReset
    {
        return PasswordReset::where('email', $email)
            ->where('otp', $otp)
            ->where('expires_at', '>', now())
            ->first();
    }
}
