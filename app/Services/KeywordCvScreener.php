<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CvScreenerInterface;
use App\Contracts\ScreeningResult;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;

class KeywordCvScreener implements CvScreenerInterface
{
    public function screen(Application $application): ScreeningResult
    {
        $vacancy = $application->vacancy;

        $keywords = $vacancy->requirements_keywords ?? $vacancy->extractKeywordsFromRequirements();

        if (empty($keywords)) {
            return new ScreeningResult(
                score: 0,
                matchedKeywords: [],
                missingKeywords: [],
                details: ['message' => 'No keywords defined for vacancy'],
            );
        }

        $cvText = $this->extractTextFromCv($application->cv_path);

        if (empty($cvText)) {
            return new ScreeningResult(
                score: 0,
                matchedKeywords: [],
                missingKeywords: $keywords,
                details: ['message' => 'Could not extract text from CV'],
            );
        }

        $cvTextLower = strtolower($cvText);
        $matchedKeywords = [];
        $missingKeywords = [];

        foreach ($keywords as $keyword) {
            $keywordLower = strtolower($keyword);

            if ($this->keywordMatches($cvTextLower, $keywordLower)) {
                $matchedKeywords[] = $keyword;
            } else {
                $missingKeywords[] = $keyword;
            }
        }

        $score = $this->calculateScore($matchedKeywords, $keywords);

        $candidateSkills = $application->candidate->skills ?? [];
        $skillMatches = $this->matchSkills($candidateSkills, $keywords);

        $finalScore = ($score * 0.7) + ($skillMatches['score'] * 0.3);

        return new ScreeningResult(
            score: round($finalScore, 2),
            matchedKeywords: array_unique(array_merge($matchedKeywords, $skillMatches['matched'])),
            missingKeywords: array_diff($missingKeywords, $skillMatches['matched']),
            details: [
                'cv_keyword_score' => $score,
                'skill_match_score' => $skillMatches['score'],
                'total_keywords' => count($keywords),
                'cv_matched_count' => count($matchedKeywords),
                'skill_matched_count' => count($skillMatches['matched']),
                'cv_word_count' => str_word_count($cvText),
            ],
        );
    }

    public function screenBatch(iterable $applications): array
    {
        $results = [];

        foreach ($applications as $application) {
            $results[$application->id] = $this->screen($application);
        }

        return $results;
    }

    public function extractTextFromCv(string $cvPath): string
    {
        $fullPath = Storage::disk('local')->path($cvPath);

        if (!file_exists($fullPath)) {
            return '';
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => $this->extractFromPdf($fullPath),
            'docx' => $this->extractFromDocx($fullPath),
            'doc' => $this->extractFromDoc($fullPath),
            'txt' => file_get_contents($fullPath) ?: '',
            default => '',
        };
    }

    protected function extractFromPdf(string $path): string
    {
        try {
            $parser = new PdfParser();
            $pdf = $parser->parseFile($path);
            return $pdf->getText();
        } catch (\Exception $e) {
            report($e);
            return '';
        }
    }

    protected function extractFromDocx(string $path): string
    {
        try {
            $phpWord = WordIOFactory::load($path);
            $text = '';

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $text .= $element->getText() . ' ';
                    } elseif (method_exists($element, 'getElements')) {
                        foreach ($element->getElements() as $childElement) {
                            if (method_exists($childElement, 'getText')) {
                                $text .= $childElement->getText() . ' ';
                            }
                        }
                    }
                }
            }

            return $text;
        } catch (\Exception $e) {
            report($e);
            return '';
        }
    }

    protected function extractFromDoc(string $path): string
    {
        try {
            $phpWord = WordIOFactory::load($path, 'MsDoc');
            $text = '';

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $text .= $element->getText() . ' ';
                    }
                }
            }

            return $text;
        } catch (\Exception $e) {
            report($e);
            return '';
        }
    }

    protected function keywordMatches(string $text, string $keyword): bool
    {
        $patterns = [
            '/\b' . preg_quote($keyword, '/') . '\b/i',
            '/\b' . preg_quote(str_replace(['+', '#'], ['plus', 'sharp'], $keyword), '/') . '\b/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }

    protected function calculateScore(array $matched, array $total): float
    {
        if (empty($total)) {
            return 0;
        }

        return (count($matched) / count($total)) * 100;
    }

    protected function matchSkills(array $candidateSkills, array $keywords): array
    {
        $matched = [];

        foreach ($candidateSkills as $skill) {
            $skillLower = strtolower($skill);

            foreach ($keywords as $keyword) {
                if (str_contains($skillLower, strtolower($keyword)) ||
                    str_contains(strtolower($keyword), $skillLower)) {
                    $matched[] = $skill;
                    break;
                }
            }
        }

        $score = empty($keywords) ? 0 : (count($matched) / count($keywords)) * 100;

        return [
            'matched' => $matched,
            'score' => $score,
        ];
    }
}