<?php

namespace App\Filament\Admin\Resources;

use App\Enums\EmploymentType;
use App\Enums\VacancyStatus;
use App\Filament\Admin\Resources\VacancyResource\Pages;
use App\Filament\Admin\Resources\VacancyResource\RelationManagers;
use App\Models\Vacancy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Recruitment';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', VacancyStatus::OPEN)->count() ?: null;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', \Str::slug($state) . '-' . \Str::random(6))),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\Select::make('status')
                            ->options(VacancyStatus::class)
                            ->default(VacancyStatus::DRAFT)
                            ->required(),

                        Forms\Components\Select::make('employment_type')
                            ->options(EmploymentType::class)
                            ->default(EmploymentType::FULL_TIME)
                            ->required(),

                        Forms\Components\TextInput::make('location')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('deadline')
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Job Details')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('requirements')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull()
                            ->helperText('Enter job requirements. Keywords will be automatically extracted for CV screening.'),
                    ]),

                Forms\Components\Section::make('Salary Information')
                    ->schema([
                        Forms\Components\TextInput::make('salary_min')
                            ->numeric()
                            ->prefix('$')
                            ->nullable(),

                        Forms\Components\TextInput::make('salary_max')
                            ->numeric()
                            ->prefix('$')
                            ->nullable(),

                        Forms\Components\Select::make('salary_currency')
                            ->options([
                                'USD' => 'USD',
                                'EUR' => 'EUR',
                                'GBP' => 'GBP',
                                'PKR' => 'PKR',
                            ])
                            ->default('USD'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Pipeline Configuration')
                    ->schema([
                        Forms\Components\CheckboxList::make('pipeline_stages')
                            ->options([
                                'applied' => 'Applied',
                                'screening' => 'Screening',
                                'interview' => 'Interview',
                                'offer' => 'Offer',
                                'hired' => 'Hired',
                                'rejected' => 'Rejected',
                            ])
                            ->default(['applied', 'screening', 'interview', 'offer', 'hired', 'rejected'])
                            ->columns(3),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (VacancyStatus $state): string => $state->color()),

                Tables\Columns\TextColumn::make('employment_type')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('applications_count')
                    ->counts('applications')
                    ->label('Applications')
                    ->sortable(),

                Tables\Columns\TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(VacancyStatus::class),

                Tables\Filters\SelectFilter::make('employment_type')
                    ->options(EmploymentType::class),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('publish')
                        ->icon('heroicon-o-globe-alt')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (Vacancy $record) => $record->isDraft())
                        ->action(fn (Vacancy $record) => $record->update([
                            'status' => VacancyStatus::OPEN,
                            'published_at' => now(),
                        ])),
                    Tables\Actions\Action::make('close')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Vacancy $record) => $record->isOpen())
                        ->action(fn (Vacancy $record) => $record->update(['status' => VacancyStatus::CLOSED])),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ApplicationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVacancies::route('/'),
            'create' => Pages\CreateVacancy::route('/create'),
            'view' => Pages\ViewVacancy::route('/{record}'),
            'edit' => Pages\EditVacancy::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}