<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'candidate_id',
        'vacancy_id',
        'cv_path',
        'cv_original_name',
        'cover_letter',
        'status',
        'screening_score',
        'screening_details',
        'admin_notes',
        'screened_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'screening_score' => 'decimal:2',
            'screening_details' => 'array',
            'screened_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Application $application) {
            $application->recordStatusChange(null, $application->status);
        });

        static::updating(function (Application $application) {
            if ($application->isDirty('status')) {
                $oldStatus = $application->getOriginal('status');
                $application->recordStatusChange($oldStatus, $application->status);
            }
        });
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function recordStatusChange(?ApplicationStatus $fromStatus, ApplicationStatus $toStatus, ?string $notes = null): void
    {
        ApplicationStatusHistory::create([
            'application_id' => $this->id,
            'changed_by' => auth()->id(),
            'from_status' => $fromStatus?->value,
            'to_status' => $toStatus->value,
            'notes' => $notes,
        ]);
    }

    public function moveToStage(ApplicationStatus $status, ?string $notes = null): bool
    {
        if ($this->status === $status) {
            return false;
        }

        $this->status = $status;
        $this->save();

        return true;
    }

    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    public function isFinal(): bool
    {
        return $this->status->isFinal();
    }

    public function isHired(): bool
    {
        return $this->status === ApplicationStatus::HIRED;
    }

    public function isRejected(): bool
    {
        return $this->status === ApplicationStatus::REJECTED;
    }

    public function hasBeenScreened(): bool
    {
        return $this->screened_at !== null;
    }

    public function getScreeningScorePercentageAttribute(): ?float
    {
        if ($this->screening_score === null) {
            return null;
        }

        return min(100, max(0, (float) $this->screening_score));
    }

    public function getScreeningScoreLabelAttribute(): string
    {
        if ($this->screening_score === null) {
            return 'Not Screened';
        }

        $score = (float) $this->screening_score;

        return match (true) {
            $score >= 80 => 'Excellent',
            $score >= 60 => 'Good',
            $score >= 40 => 'Fair',
            $score >= 20 => 'Poor',
            default => 'Very Poor',
        };
    }

    public function getTimeInCurrentStageAttribute(): string
    {
        $lastChange = $this->statusHistory()->first();

        if (!$lastChange) {
            return $this->created_at->diffForHumans();
        }

        return $lastChange->created_at->diffForHumans();
    }

    public function scopeByStatus($query, ApplicationStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            ApplicationStatus::HIRED,
            ApplicationStatus::REJECTED,
            ApplicationStatus::WITHDRAWN,
        ]);
    }

    public function scopeScreened($query)
    {
        return $query->whereNotNull('screened_at');
    }

    public function scopeUnscreened($query)
    {
        return $query->whereNull('screened_at');
    }

    public function scopeHighScore($query, float $minScore = 70)
    {
        return $query->where('screening_score', '>=', $minScore);
    }
}