<?php

namespace App\Enums;

enum PostStatusEnum: int
{
    case PENDING = 1;
    case ACTIVE = 2;
    case SOLD = 3;
    case REMOVED = 4;

    public function toString(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::ACTIVE => 'Active',
            self::SOLD => 'Sold',
            self::REMOVED => 'Removed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::ACTIVE => 'success',
            self::SOLD => 'info',
            self::REMOVED => 'danger',
        };
    }
}