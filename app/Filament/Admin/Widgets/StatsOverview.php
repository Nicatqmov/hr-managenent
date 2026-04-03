<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\ApplicationStatus;
use App\Enums\VacancyStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $openVacancies = Vacancy::where('status', VacancyStatus::OPEN)->count();
        $totalApplications = Application::count();
        $newApplications = Application::where('status', ApplicationStatus::APPLIED)->count();
        $totalCandidates = User::candidates()->count();

        $weeklyApplications = Application::where('created_at', '>=', now()->subWeek())->count();
        $previousWeekApplications = Application::whereBetween('created_at', [now()->subWeeks(2), now()->subWeek()])->count();

        $applicationTrend = $previousWeekApplications > 0
            ? round((($weeklyApplications - $previousWeekApplications) / $previousWeekApplications) * 100)
            : 0;

        return [
            Stat::make('Open Vacancies', $openVacancies)
                ->description('Active job postings')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('Total Applications', $totalApplications)
                ->description($weeklyApplications . ' this week')
                ->descriptionIcon($applicationTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($applicationTrend >= 0 ? 'success' : 'danger'),

            Stat::make('New Applications', $newApplications)
                ->description('Awaiting review')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Candidates', $totalCandidates)
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
