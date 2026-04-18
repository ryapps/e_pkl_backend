<?php

namespace App\Helpers\Enum;

enum RoleEnum: string
{
    /**
     * Memperbarui Role
     * 
     */
    
    case SUPERADMIN = "superadmin";
    case PERUSAHAAN = "perusahaan";
    case CABANG = "cabang";
    case ADMIN = "admin";
    case MENTOR = "mentor";
    case PESERTA = "peserta";

    public static function all(): string
    {
        return implode(
            '|',
            [
                self::SUPERADMIN->value,
                self::PERUSAHAAN->value,
                self::CABANG->value,
                self::ADMIN->value,
                self::MENTOR->value,
                self::PESERTA->value,
            ]
        );
    }
}
