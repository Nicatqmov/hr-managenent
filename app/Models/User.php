<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'location',
        'years_of_experience',
        'skills',
        'education',
        'cv_path',
        'cv_original_name',
        'profile_completed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'skills' => 'array',
            'years_of_experience' => 'integer',
            'profile_completed' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isAdmin();
        }

        return true;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isCandidate(): bool
    {
        return $this->role === UserRole::CANDIDATE;
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'candidate_id');
    }

    public function createdVacancies(): HasMany
    {
        return $this->hasMany(Vacancy::class, 'created_by');
    }

    public function getSkillsArrayAttribute(): array
    {
        return $this->skills ?? [];
    }

    public function hasAppliedTo(Vacancy $vacancy): bool
    {
        return $this->applications()->where('vacancy_id', $vacancy->id)->exists();
    }

    public function getApplicationFor(Vacancy $vacancy): ?Application
    {
        return $this->applications()->where('vacancy_id', $vacancy->id)->first();
    }

    public function hasCv(): bool
    {
        return !empty($this->cv_path);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', UserRole::ADMIN);
    }

    public function scopeCandidates($query)
    {
        return $query->where('role', UserRole::CANDIDATE);
    }

    public function scopeWithCompletedProfile($query)
    {
        return $query->where('profile_completed', true);
    }
}