<?php

namespace App\Http\Controllers;

use App\Enums\EmploymentType;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vacancy::active()
            ->withCount('applications')
            ->latest('published_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                    ->orWhere('description', 'ilike', "%{$search}%")
                    ->orWhere('location', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('employment_type', $request->type);
        }

        if ($request->filled('location')) {
            $query->where('location', 'ilike', "%{$request->location}%");
        }

        $vacancies = $query->paginate(12)->withQueryString();

        $employmentTypes = EmploymentType::cases();

        return view('vacancies.index', compact('vacancies', 'employmentTypes'));
    }

    public function show(Vacancy $vacancy): View
    {
        if (!$vacancy->isOpen()) {
            abort(404);
        }

        $hasApplied = false;
        $application = null;

        if (auth()->check() && auth()->user()->isCandidate()) {
            $hasApplied = auth()->user()->hasAppliedTo($vacancy);
            $application = auth()->user()->getApplicationFor($vacancy);
        }

        return view('vacancies.show', compact('vacancy', 'hasApplied', 'application'));
    }
}
