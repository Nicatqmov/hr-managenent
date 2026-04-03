<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CvScreenerInterface;
use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationService
{
    public function __construct(
        protected CvScreenerInterface $screener
    ) {}

    public function apply(User $candidate, Vacancy $vacancy, UploadedFile $cv, ?string $coverLetter = null): Application
    {
        if (!$vacancy->canAcceptApplications()) {
            throw new \Exception('This vacancy is not accepting applications.');
        }

        if ($candidate->hasAppliedTo($vacancy)) {
            throw new \Exception('You have already applied to this vacancy.');
        }

        return DB::transaction(function () use ($candidate, $vacancy, $cv, $coverLetter) {
            $cvPath = $cv->store('cvs/' . $candidate->id, 'local');

            $application = Application::create([
                'candidate_id' => $candidate->id,
                'vacancy_id' => $vacancy->id,
                'cv_path' => $cvPath,
                'cv_original_name' => $cv->getClientOriginalName(),
                'cover_letter' => $coverLetter,
                'status' => ApplicationStatus::APPLIED,
            ]);

            $this->screenApplication($application);

            return $application->fresh();
        });
    }

    public function screenApplication(Application $application): Application
    {
        $result = $this->screener->screen($application);

        $application->update([
            'screening_score' => $result->score,
            'screening_details' => $result->toArray(),
            'screened_at' => now(),
        ]);

        return $application;
    }

    public function screenUnscreenedApplications(Vacancy $vacancy): int
    {
        $applications = $vacancy->applications()->unscreened()->get();
        $count = 0;

        foreach ($applications as $application) {
            $this->screenApplication($application);
            $count++;
        }

        return $count;
    }

    public function moveToStage(Application $application, ApplicationStatus $status, ?string $notes = null): Application
    {
        if ($application->status === $status) {
            return $application;
        }

        $application->update(['status' => $status]);

        if ($notes) {
            $application->update(['admin_notes' => $application->admin_notes . "\n\n" . now()->format('Y-m-d H:i') . ": " . $notes]);
        }

        return $application->fresh();
    }

    public function bulkMoveToStage(array $applicationIds, ApplicationStatus $status): int
    {
        $count = 0;

        foreach ($applicationIds as $id) {
            $application = Application::find($id);
            if ($application && $application->status !== $status) {
                $this->moveToStage($application, $status);
                $count++;
            }
        }

        return $count;
    }

    public function withdraw(Application $application): Application
    {
        if ($application->isFinal()) {
            throw new \Exception('Cannot withdraw a finalized application.');
        }

        return $this->moveToStage($application, ApplicationStatus::WITHDRAWN);
    }

    public function reject(Application $application, ?string $reason = null): Application
    {
        return $this->moveToStage($application, ApplicationStatus::REJECTED, $reason);
    }

    public function hire(Application $application): Application
    {
        return $this->moveToStage($application, ApplicationStatus::HIRED);
    }

    public function getStatisticsForVacancy(Vacancy $vacancy): array
    {
        $applications = $vacancy->applications;

        $byStatus = [];
        foreach (ApplicationStatus::cases() as $status) {
            $byStatus[$status->value] = $applications->where('status', $status)->count();
        }

        $scores = $applications->whereNotNull('screening_score')->pluck('screening_score');

        return [
            'total' => $applications->count(),
            'by_status' => $byStatus,
            'screened_count' => $applications->whereNotNull('screened_at')->count(),
            'avg_score' => $scores->isNotEmpty() ? round($scores->avg(), 2) : null,
            'high_score_count' => $scores->filter(fn ($s) => $s >= 70)->count(),
        ];
    }
}