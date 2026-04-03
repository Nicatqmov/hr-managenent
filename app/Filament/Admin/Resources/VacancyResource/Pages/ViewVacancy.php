<?php

namespace App\Filament\Admin\Resources\VacancyResource\Pages;

use App\Enums\VacancyStatus;
use App\Filament\Admin\Resources\VacancyResource;
use App\Services\ApplicationService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewVacancy extends ViewRecord
{
    protected static string $resource = VacancyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('publish')
                ->icon('heroicon-o-globe-alt')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->isDraft())
                ->action(function () {
                    $this->record->update([
                        'status' => VacancyStatus::OPEN,
                        'published_at' => now(),
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Vacancy Published')
                        ->body('The vacancy is now visible to candidates.')
                        ->send();
                }),
            Actions\Action::make('screen_applications')
                ->icon('heroicon-o-cpu-chip')
                ->color('warning')
                ->visible(fn () => $this->record->applications()->unscreened()->exists())
                ->action(function (ApplicationService $service) {
                    $count = $service->screenUnscreenedApplications($this->record);

                    Notification::make()
                        ->success()
                        ->title('Screening Complete')
                        ->body("Screened {$count} applications.")
                        ->send();
                }),
        ];
    }
}