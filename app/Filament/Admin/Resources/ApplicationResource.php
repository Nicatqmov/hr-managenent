<?php

namespace App\Filament\Admin\Resources;

use App\Enums\ApplicationStatus;
use App\Filament\Admin\Resources\ApplicationResource\Pages;
use App\Models\Application;
use App\Services\ApplicationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Recruitment';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', ApplicationStatus::APPLIED)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Application Details')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(ApplicationStatus::class)
                            ->required(),

                        Forms\Components\Textarea::make('admin_notes')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Screening Results')
                    ->schema([
                        Forms\Components\Placeholder::make('screening_score_display')
                            ->label('Screening Score')
                            ->content(fn ($record) => $record?->screening_score ? "{$record->screening_score}%" : 'Not screened'),

                        Forms\Components\Placeholder::make('screened_at_display')
                            ->label('Screened At')
                            ->content(fn ($record) => $record?->screened_at?->format('M d, Y H:i') ?? 'Not screened'),
                    ])
                    ->columns(2)
                    ->visibleOn('edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('candidate.name')
                    ->label('Candidate')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('vacancy.title')
                    ->label('Position')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (ApplicationStatus $state): string => $state->color()),

                Tables\Columns\TextColumn::make('screening_score')
                    ->label('Score')
                    ->numeric(1)
                    ->suffix('%')
                    ->sortable()
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state >= 70 => 'success',
                        $state >= 40 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Applied')
                    ->since()
                    ->sortable(),

                Tables\Columns\TextColumn::make('screened_at')
                    ->label('Screened')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ApplicationStatus::class),

                Tables\Filters\SelectFilter::make('vacancy_id')
                    ->label('Vacancy')
                    ->relationship('vacancy', 'title'),

                Tables\Filters\Filter::make('high_score')
                    ->label('High Score (70%+)')
                    ->query(fn (Builder $query) => $query->where('screening_score', '>=', 70)),

                Tables\Filters\Filter::make('unscreened')
                    ->label('Not Screened')
                    ->query(fn (Builder $query) => $query->whereNull('screened_at')),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),

                    Tables\Actions\Action::make('download_cv')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->url(fn ($record) => route('admin.applications.download-cv', $record))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('screen')
                        ->icon('heroicon-o-cpu-chip')
                        ->color('warning')
                        ->visible(fn ($record) => !$record->hasBeenScreened())
                        ->action(function ($record, ApplicationService $service) {
                            $service->screenApplication($record);

                            Notification::make()
                                ->success()
                                ->title('Application Screened')
                                ->body("Score: {$record->fresh()->screening_score}%")
                                ->send();
                        }),

                    Tables\Actions\Action::make('move_stage')
                        ->icon('heroicon-o-arrow-right')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options(ApplicationStatus::class)
                                ->required(),
                            Forms\Components\Textarea::make('notes'),
                        ])
                        ->action(function ($record, array $data, ApplicationService $service) {
                            $service->moveToStage($record, ApplicationStatus::from($data['status']), $data['notes']);

                            Notification::make()
                                ->success()
                                ->title('Status Updated')
                                ->send();
                        }),

                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulk_screen')
                        ->icon('heroicon-o-cpu-chip')
                        ->action(function ($records, ApplicationService $service) {
                            foreach ($records as $record) {
                                if (!$record->hasBeenScreened()) {
                                    $service->screenApplication($record);
                                }
                            }

                            Notification::make()
                                ->success()
                                ->title('Screening Complete')
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('bulk_move')
                        ->icon('heroicon-o-arrow-right')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options(ApplicationStatus::class)
                                ->required(),
                        ])
                        ->action(function ($records, array $data, ApplicationService $service) {
                            $service->bulkMoveToStage(
                                $records->pluck('id')->toArray(),
                                ApplicationStatus::from($data['status'])
                            );

                            Notification::make()
                                ->success()
                                ->title('Applications Updated')
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Candidate Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('candidate.name')
                            ->label('Name'),
                        Infolists\Components\TextEntry::make('candidate.email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('candidate.phone')
                            ->formatStateUsing(fn ($state) =>
                                is_array($state)
                                    ? implode(' ', array_filter($state))
                                    : $state
                            )
                            ->label('Phone'),
                        Infolists\Components\TextEntry::make('candidate.location')
                            ->formatStateUsing(fn ($state) =>
                                is_array($state)
                                    ? implode(', ', array_filter($state))
                                    : $state
                            )
                            ->label('Location'),
                        Infolists\Components\TextEntry::make('candidate.years_of_experience')
                            ->label('Experience')
                            ->suffix(' years'),
                        Infolists\Components\TextEntry::make('candidate.skills')
                            ->formatStateUsing(fn ($state) =>
                                is_array($state) ? implode(', ', $state) : $state
                            )
                            ->label('Skills')
                            ->badge()
                            ->separator(','),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Application Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('vacancy.title')
                            ->label('Position'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (ApplicationStatus $state): string => $state->color()),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Applied On')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('cv_original_name')
                            ->label('CV File'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Cover Letter')
                    ->schema([
                        Infolists\Components\TextEntry::make('cover_letter')
                            ->prose()
                            ->hiddenLabel(),
                    ])
                    ->collapsed()
                    ->visible(fn ($record) => !empty($record->cover_letter)),

                Infolists\Components\Section::make('Screening Results')
                    ->schema([
                        Infolists\Components\TextEntry::make('screening_score')
                            ->label('Score')
                            ->suffix('%')
                            ->color(fn ($state) => match (true) {
                                $state >= 70 => 'success',
                                $state >= 40 => 'warning',
                                default => 'danger',
                            }),
                        Infolists\Components\TextEntry::make('screening_score_label')
                            ->label('Rating'),
                        Infolists\Components\TextEntry::make('screened_at')
                            ->label('Screened At')
                            ->dateTime(),
                        Infolists\Components\KeyValueEntry::make('screening_details')
                            ->label('Details')
                            ->columnSpanFull()
                            ->state(function ($record) {
                                $state = $record?->screening_details;

                                if (! is_array($state)) {
                                    return [];
                                }

                                // KeyValueEntry needs: array<string, string>
                                return collect($state)
                                    ->map(function ($value) {
                                        if (is_array($value)) {
                                            // flatten arrays like ['a', 'b'] => "a, b"
                                            return implode(', ', array_filter($value, fn ($v) => filled($v)));
                                        }

                                        if (is_bool($value)) {
                                            return $value ? 'Yes' : 'No';
                                        }

                                        if (is_null($value)) {
                                            return '—';
                                        }

                                        // objects / anything else
                                        return is_scalar($value) ? (string) $value : json_encode($value);
                                    })
                                    ->toArray();
                            })
                    ])
                    ->columns(3)
                    ->visible(fn ($record) => $record->hasBeenScreened()),

                Infolists\Components\Section::make('Admin Notes')
                    ->schema([
                        Infolists\Components\TextEntry::make('admin_notes')
                            ->prose()
                            ->hiddenLabel(),
                    ])
                    ->collapsed()
                    ->visible(fn ($record) => !empty($record->admin_notes)),

                Infolists\Components\Section::make('Status History')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('statusHistory')
                            ->hiddenLabel()
                            ->schema([
                                Infolists\Components\TextEntry::make('transition_label')
                                    ->formatStateUsing(fn ($state) =>
                                        is_array($state) ? implode(' → ', $state) : $state
                                    )
                                    ->label('Transition'),
                                Infolists\Components\TextEntry::make('changedBy.name')
                                    ->label('By')
                                    ->default('System'),
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Date')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('notes')
                                    ->label('Notes'),
                            ])
                            ->columns(4),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'view' => Pages\ViewApplication::route('/{record}'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['candidate', 'vacancy'])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
