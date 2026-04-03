<?php

declare(strict_types=1);

namespace App\Enums;

enum VacancyStatus: string
{
    case DRAFT = 'draft';
    case OPEN = 'open';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::OPEN => 'Open',
            self::CLOSED => 'Closed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::OPEN => 'green',
            self::CLOSED => 'red',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::OPEN;
    }
}