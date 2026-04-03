<?php

namespace App\Filament\Admin\Resources\ApplicationResource\Pages;

use App\Enums\ApplicationStatus;
use App\Filament\Admin\Resources\ApplicationResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListApplications extends ListRecords
{
    protected static string $resource = ApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Applications')
                ->badge(fn () => $this->getModel()::count()),

            'new' => Tab::make('New')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::APPLIED))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::APPLIED)->count())
                ->badgeColor('warning'),

            'screening' => Tab::make('Screening')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::SCREENING))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::SCREENING)->count()),

            'interview' => Tab::make('Interview')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::INTERVIEW))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::INTERVIEW)->count())
                ->badgeColor('info'),

            'offer' => Tab::make('Offer')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::OFFER))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::OFFER)->count())
                ->badgeColor('success'),

            'hired' => Tab::make('Hired')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::HIRED))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::HIRED)->count())
                ->badgeColor('success'),

            'rejected' => Tab::make('Rejected')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::REJECTED))
                ->badge(fn () => $this->getModel()::where('status', ApplicationStatus::REJECTED)->count())
                ->badgeColor('danger'),
        ];
    }
}