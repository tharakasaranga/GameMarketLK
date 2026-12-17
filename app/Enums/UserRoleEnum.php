<?php

namespace App\Enums;

enum UserRoleEnum: int
{
    case USER = 1;
    case ADMIN = 2;

    public function toString(): string
    {
        return match ($this) {
            self::USER => 'User',
            self::ADMIN => 'Admin',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::USER => 'primary',
            self::ADMIN => 'danger',
        };
    }
}