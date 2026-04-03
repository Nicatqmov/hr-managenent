<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Application $application): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $application->candidate_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isCandidate();
    }

    public function update(User $user, Application $application): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->isAdmin();
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $application->candidate_id === $user->id && $application->isActive();
    }

    public function restore(User $user, Application $application): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Application $application): bool
    {
        return $user->isAdmin();
    }
}
