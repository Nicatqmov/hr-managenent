<?php

declare(strict_types=1);

namespace App\Enums;

enum ApplicationStatus: string
{
    case APPLIED = 'applied';
    case SCREENING = 'screening';
    case INTERVIEW = 'interview';
    case OFFER = 'offer';
    case HIRED = 'hired';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::APPLIED => 'Applied',
            self::SCREENING => 'Screening',
            self::INTERVIEW => 'Interview',
            self::OFFER => 'Offer',
            self::HIRED => 'Hired',
            self::REJECTED => 'Rejected',
            self::WITHDRAWN => 'Withdrawn',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::APPLIED => 'blue',
            self::SCREENING => 'yellow',
            self::INTERVIEW => 'purple',
            self::OFFER => 'indigo',
            self::HIRED => 'green',
            self::REJECTED => 'red',
            self::WITHDRAWN => 'gray',
        };
    }

    public function isActive(): bool
    {
        return !in_array($this, [self::HIRED, self::REJECTED, self::WITHDRAWN]);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::HIRED, self::REJECTED, self::WITHDRAWN]);
    }

    public static function defaultPipelineStages(): array
    {
        return [
            self::APPLIED,
            self::SCREENING,
            self::INTERVIEW,
            self::OFFER,
            self::HIRED,
            self::REJECTED,
        ];
    }

    public static function activeStages(): array
    {
        return array_filter(self::cases(), fn ($status) => $status->isActive());
    }
}