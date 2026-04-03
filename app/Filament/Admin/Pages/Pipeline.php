<?php

namespace App\Filament\Admin\Pages;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;

class Pipeline extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Pipeline Board';

    protected static ?string $navigationGroup = 'Recruitment';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.admin.pages.pipeline';

    #[Url]
    public ?int $vacancy_id = null;

    public function mount(): void
    {
        $this->vacancy_id = $this->vacancy_id ?? Vacancy::published()->first()?->id;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('vacancy_id')
                    ->label('Select Vacancy')
                    ->options(Vacancy::pluck('title', 'id'))
                    ->live()
                    ->afterStateUpdated(fn ($state) => $this->vacancy_id = $state),
            ]);
    }

    public function getVacancy(): ?Vacancy
    {
        return $this->vacancy_id ? Vacancy::find($this->vacancy_id) : null;
    }

    public function getApplicationsByStage(): array
    {
        if (!$this->vacancy_id) {
            return [];
        }

        $stages = [];

        foreach (ApplicationStatus::activeStages() as $status) {
            $stages[$status->value] = [
                'status' => $status,
                'applications' => Application::where('vacancy_id', $this->vacancy_id)
                    ->where('status', $status)
                    ->with('candidate')
                    ->orderBy('screening_score', 'desc')
                    ->get(),
            ];
        }

        return $stages;
    }

    public function moveApplication(int $applicationId, string $newStatus): void
    {
        $application = Application::findOrFail($applicationId);
        $status = ApplicationStatus::from($newStatus);

        app(ApplicationService::class)->moveToStage($application, $status);

        Notification::make()
            ->success()
            ->title('Application moved to ' . $status->label())
            ->send();
    }
}
