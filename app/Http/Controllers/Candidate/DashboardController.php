<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $applications = $user->applications()
            ->with('vacancy')
            ->latest()
            ->get();

        $stats = [
            'total_applications' => $applications->count(),
            'active_applications' => $applications->filter(fn ($app) => $app->isActive())->count(),
            'interviews' => $applications->filter(fn ($app) => $app->status->value === 'interview')->count(),
        ];

        return view('candidate.dashboard', compact('applications', 'stats'));
    }
}
