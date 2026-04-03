<?php

declare(strict_types=1);

namespace App\Contracts;

class ScreeningResult
{
    public function __construct(
        public readonly float $score,
        public readonly array $matchedKeywords,
        public readonly array $missingKeywords,
        public readonly array $details,
    ) {}

    public function toArray(): array
    {
        return [
            'score' => $this->score,
            'matched_keywords' => $this->matchedKeywords,
            'missing_keywords' => $this->missingKeywords,
            'details' => $this->details,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            score: $data['score'] ?? 0,
            matchedKeywords: $data['matched_keywords'] ?? [],
            missingKeywords: $data['missing_keywords'] ?? [],
            details: $data['details'] ?? [],
        );
    }
}