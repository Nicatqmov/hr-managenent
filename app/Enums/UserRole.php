<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case CANDIDATE = 'candidate';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATE => 'Candidate',
            self::ADMIN => 'Admin',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::ADMIN;
    }

    public function isCandidate(): bool
    {
        return $this === self::CANDIDATE;
    }
}
