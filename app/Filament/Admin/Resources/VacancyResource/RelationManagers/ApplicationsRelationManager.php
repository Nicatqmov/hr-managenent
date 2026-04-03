<?php

namespace App\Filament\Admin\Resources\VacancyResource\RelationManagers;

use App\Enums\ApplicationStatus;
use App\Services\ApplicationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ApplicationsRelationManager extends RelationManager
{
    protected static string $relationship = 'applications';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->options(ApplicationStatus::class)
                    ->required(),

                Forms\Components\Textarea::make('admin_notes')
                    ->rows(4),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('candidate.name')
                    ->label('Candidate')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('candidate.email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (ApplicationStatus $state): string => $state->color()),

                Tables\Columns\TextColumn::make('screening_score')
                    ->label('Score')
                    ->numeric(1)
                    ->suffix('%')
                    ->sortable()
                    ->color(fn ($state) => match (true) {
                        $state >= 70 => 'success',
                        $state >= 40 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Applied')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ApplicationStatus::class),
            ])
            ->headerActions([
                Tables\Actions\Action::make('screen_all')
                    ->label('Screen All')
                    ->icon('heroicon-o-cpu-chip')
                    ->color('warning')
                    ->action(function (ApplicationService $service) {
                        $count = $service->screenUnscreenedApplications($this->ownerRecord);

                        Notification::make()
                            ->success()
                            ->title('Screening Complete')
                            ->body("Screened {$count} applications.")
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('view_cv')
                        ->icon('heroicon-o-document')
                        ->url(fn ($record) => Storage::url($record->cv_path))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('move_to_stage')
                        ->icon('heroicon-o-arrow-right')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options(ApplicationStatus::class)
                                ->required(),
                            Forms\Components\Textarea::make('notes')
                                ->label('Notes (optional)'),
                        ])
                        ->action(function ($record, array $data, ApplicationService $service) {
                            $service->moveToStage(
                                $record,
                                ApplicationStatus::from($data['status']),
                                $data['notes'] ?? null
                            );

                            Notification::make()
                                ->success()
                                ->title('Status Updated')
                                ->send();
                        }),

                    Tables\Actions\Action::make('reject')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->form([
                            Forms\Components\Textarea::make('reason')
                                ->label('Rejection Reason (optional)'),
                        ])
                        ->action(function ($record, array $data, ApplicationService $service) {
                            $service->reject($record, $data['reason'] ?? null);

                            Notification::make()
                                ->success()
                                ->title('Application Rejected')
                                ->send();
                        }),

                    Tables\Actions\Action::make('hire')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($record, ApplicationService $service) {
                            $service->hire($record);

                            Notification::make()
                                ->success()
                                ->title('Candidate Hired!')
                                ->send();
                        }),

                    Tables\Actions\ViewAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulk_move_stage')
                        ->icon('heroicon-o-arrow-right')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options(ApplicationStatus::class)
                                ->required(),
                        ])
                        ->action(function ($records, array $data, ApplicationService $service) {
                            foreach ($records as $record) {
                                $service->moveToStage($record, ApplicationStatus::from($data['status']));
                            }

                            Notification::make()
                                ->success()
                                ->title('Applications Updated')
                                ->body(count($records) . ' applications moved.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('screening_score', 'desc');
    }
}