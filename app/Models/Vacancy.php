<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\EmploymentType;
use App\Enums\VacancyStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Vacancy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'description',
        'requirements',
        'requirements_keywords',
        'location',
        'employment_type',
        'status',
        'salary_min',
        'salary_max',
        'salary_currency',
        'deadline',
        'pipeline_stages',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'employment_type' => EmploymentType::class,
            'status' => VacancyStatus::class,
            'requirements_keywords' => 'array',
            'pipeline_stages' => 'array',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'deadline' => 'date',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Vacancy $vacancy) {
            if (empty($vacancy->slug)) {
                $vacancy->slug = Str::slug($vacancy->title) . '-' . Str::random(6);
            }

            if (empty($vacancy->pipeline_stages)) {
                $vacancy->pipeline_stages = array_map(
                    fn (ApplicationStatus $status) => $status->value,
                    ApplicationStatus::defaultPipelineStages()
                );
            }
        });

        static::updating(function (Vacancy $vacancy) {
            if ($vacancy->isDirty('status') && $vacancy->status === VacancyStatus::OPEN && !$vacancy->published_at) {
                $vacancy->published_at = now();
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function isOpen(): bool
    {
        return $this->status === VacancyStatus::OPEN;
    }

    public function isDraft(): bool
    {
        return $this->status === VacancyStatus::DRAFT;
    }

    public function isClosed(): bool
    {
        return $this->status === VacancyStatus::CLOSED;
    }

    public function isExpired(): bool
    {
        return $this->deadline && $this->deadline->isPast();
    }

    public function canAcceptApplications(): bool
    {
        return $this->isOpen() && !$this->isExpired();
    }

    public function getPipelineStagesAttribute($value): array
    {
        $stages = $value ? json_decode($value, true) : null;

        if (empty($stages)) {
            return array_map(
                fn (ApplicationStatus $status) => $status->value,
                ApplicationStatus::defaultPipelineStages()
            );
        }

        return $stages;
    }

    public function getFormattedSalaryAttribute(): ?string
    {
        if (!$this->salary_min && !$this->salary_max) {
            return null;
        }

        $currency = $this->salary_currency ?? 'USD';

        if ($this->salary_min && $this->salary_max) {
            return sprintf(
                '%s %s - %s',
                $currency,
                number_format((float) $this->salary_min),
                number_format((float) $this->salary_max)
            );
        }

        if ($this->salary_min) {
            return sprintf('%s %s+', $currency, number_format((float) $this->salary_min));
        }

        return sprintf('Up to %s %s', $currency, number_format((float) $this->salary_max));
    }

    public function getApplicationCountAttribute(): int
    {
        return $this->applications()->count();
    }

    public function getApplicationsByStageAttribute(): array
    {
        return $this->applications()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function scopePublished($query)
    {
        return $query->where('status', VacancyStatus::OPEN);
    }

    public function scopeActive($query)
    {
        return $query->where('status', VacancyStatus::OPEN)
            ->where(function ($q) {
                $q->whereNull('deadline')
                    ->orWhere('deadline', '>=', now());
            });
    }

    public function scopeByEmploymentType($query, EmploymentType $type)
    {
        return $query->where('employment_type', $type);
    }

    public function extractKeywordsFromRequirements(): array
    {
        $text = strtolower($this->requirements);

        $text = preg_replace('/[^a-z0-9\s\+\#\.]/', ' ', $text);

        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'by', 'from', 'as', 'is', 'was', 'are', 'were', 'been',
            'be', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would',
            'could', 'should', 'may', 'might', 'must', 'shall', 'can', 'need',
            'we', 'you', 'your', 'our', 'their', 'its', 'this', 'that', 'these',
            'those', 'experience', 'years', 'work', 'working', 'ability', 'strong',
            'good', 'excellent', 'required', 'preferred', 'minimum', 'must', 'etc',
        ];

        $keywords = array_filter($words, function ($word) use ($stopWords) {
            return strlen($word) >= 2 && !in_array($word, $stopWords);
        });

        $frequency = array_count_values($keywords);
        arsort($frequency);

        return array_slice(array_keys($frequency), 0, 50);
    }

    public function updateKeywords(): void
    {
        $this->requirements_keywords = $this->extractKeywordsFromRequirements();
        $this->saveQuietly();
    }

    public function getLocationAttribute($value): string
    {
        if (is_array($value)) {
            return implode(', ', array_filter($value));
        }

        return (string) $value;
    }
}
