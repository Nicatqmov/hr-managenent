<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ApplicationController extends Controller
{
    use AuthorizesRequests;
    
    public function __construct(
        protected ApplicationService $applicationService
    ) {}

    public function index(): View
    {
        $applications = auth()->user()
            ->applications()
            ->with('vacancy')
            ->latest()
            ->paginate(10);

        return view('candidate.applications.index', compact('applications'));
    }

    public function show(Application $application): View
    {
        $this->authorize('view', $application);

        $application->load(['vacancy', 'statusHistory.changedBy']);

        return view('candidate.applications.show', compact('application'));
    }

    public function create(Vacancy $vacancy): View
    {
        if (!$vacancy->canAcceptApplications()) {
            abort(404, 'This vacancy is no longer accepting applications.');
        }

        if (auth()->user()->hasAppliedTo($vacancy)) {
            return redirect()->route('vacancies.show', $vacancy)
                ->with('error', 'You have already applied for this position.');
        }

        return view('candidate.applications.create', compact('vacancy'));
    }

    public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
    {
        if (!$vacancy->canAcceptApplications()) {
            return redirect()->route('vacancies.index')
                ->with('error', 'This vacancy is no longer accepting applications.');
        }

        if (auth()->user()->hasAppliedTo($vacancy)) {
            return redirect()->route('vacancies.show', $vacancy)
                ->with('error', 'You have already applied for this position.');
        }

        $cv = $request->file('cv') ?? null;

        if (!$cv && auth()->user()->cv_path) {
            $cv = new \Illuminate\Http\UploadedFile(
                Storage::disk('local')->path(auth()->user()->cv_path),
                auth()->user()->cv_original_name,
                null,
                null,
                true
            );
        }

        if (!$cv) {
            return redirect()->back()
                ->withErrors(['cv' => 'Please upload a CV or add one to your profile.'])
                ->withInput();
        }

        $this->applicationService->apply(
            auth()->user(),
            $vacancy,
            $cv,
            $request->cover_letter
        );

        return redirect()->route('candidate.applications.index')
            ->with('status', 'Application submitted successfully!');
    }

    public function withdraw(Application $application): RedirectResponse
    {
        $this->authorize('withdraw', $application);

        if ($application->isFinal()) {
            return redirect()->back()
                ->with('error', 'Cannot withdraw a finalized application.');
        }

        $this->applicationService->withdraw($application);

        return redirect()->route('candidate.applications.index')
            ->with('status', 'Application withdrawn successfully.');
    }

    public function downloadCv(Application $application): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('view', $application);

        if (!Storage::disk('local')->exists($application->cv_path)) {
            abort(404, 'CV not found');
        }

        return Storage::disk('local')->download(
            $application->cv_path,
            $application->cv_original_name
        );
    }
}
