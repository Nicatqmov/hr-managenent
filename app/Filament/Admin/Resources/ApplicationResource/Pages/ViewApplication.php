<?php

namespace App\Filament\Admin\Resources\ApplicationResource\Pages;

use App\Enums\ApplicationStatus;
use App\Filament\Admin\Resources\ApplicationResource;
use App\Services\ApplicationService;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;

class ViewApplication extends ViewRecord
{
    protected static string $resource = ApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),

            Actions\Action::make('download_cv')
                ->label('Download CV')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn () => route('admin.applications.download-cv', $this->record))
                ->openUrlInNewTab(),

            Actions\Action::make('screen')
                ->label('Screen CV')
                ->icon('heroicon-o-cpu-chip')
                ->color('warning')
                ->visible(fn () => !$this->record->hasBeenScreened())
                ->action(function (ApplicationService $service) {
                    $service->screenApplication($this->record);

                    Notification::make()
                        ->success()
                        ->title('Screening Complete')
                        ->body("Score: {$this->record->fresh()->screening_score}%")
                        ->send();

                    $this->refreshFormData(['screening_score', 'screening_details', 'screened_at']);
                }),

            Actions\Action::make('move_stage')
                ->label('Move to Stage')
                ->icon('heroicon-o-arrow-right')
                ->form([
//                    Select::make('status')
//                        ->options(ApplicationStatus::class)
//                        ->default($this->record->status)
//                        ->required(),
                    Select::make('status')
                        ->enum(ApplicationStatus::class)
                        ->default($this->record->status->value)
                        ->required(),
                    Textarea::make('notes')
                        ->label('Notes (optional)'),
                ])
                ->action(function (array $data, ApplicationService $service) {
                    $service->moveToStage(
                        $this->record,
                        ApplicationStatus::from($data['status']),
                        $data['notes'] ?? null
                    );

                    Notification::make()
                        ->success()
                        ->title('Status Updated')
                        ->send();

                    $this->refreshFormData(['status']);
                }),

            Actions\Action::make('hire')
                ->label('Hire')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status !== ApplicationStatus::HIRED)
                ->action(function (ApplicationService $service) {
                    $service->hire($this->record);

                    Notification::make()
                        ->success()
                        ->title('Candidate Hired!')
                        ->send();
                }),

            Actions\Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    Textarea::make('reason')
                        ->label('Rejection Reason (optional)'),
                ])
                ->visible(fn () => $this->record->status !== ApplicationStatus::REJECTED)
                ->action(function (array $data, ApplicationService $service) {
                    $service->reject($this->record, $data['reason'] ?? null);

                    Notification::make()
                        ->success()
                        ->title('Application Rejected')
                        ->send();
                }),
        ];
    }
}
