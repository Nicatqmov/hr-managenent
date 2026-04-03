<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\ApplicationStatus;
use App\Filament\Admin\Resources\ApplicationResource;
use App\Models\Application;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentApplications extends BaseWidget
{
    protected static ?string $heading = 'Recent Applications';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Application::query()
                    ->with(['candidate', 'vacancy'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('candidate.name')
                    ->label('Candidate')
                    ->searchable(),

                Tables\Columns\TextColumn::make('vacancy.title')
                    ->label('Position')
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (ApplicationStatus $state): string => $state->color()),

                Tables\Columns\TextColumn::make('screening_score')
                    ->label('Score')
                    ->suffix('%')
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state >= 70 => 'success',
                        $state >= 40 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Applied')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Application $record): string => ApplicationResource::getUrl('view', ['record' => $record]))
                    ->icon('heroicon-m-eye'),
            ])
            ->paginated(false);
    }
}
