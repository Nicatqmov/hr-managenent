<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Application;
use App\Models\Vacancy;

interface CvScreenerInterface
{
    public function screen(Application $application): ScreeningResult;

    public function screenBatch(iterable $applications): array;

    public function extractTextFromCv(string $cvPath): string;
}