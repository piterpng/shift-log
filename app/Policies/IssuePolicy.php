<?php

namespace App\Policies;

use App\Models\Issue;
use App\Models\User;

class IssuePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Issue $issue): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Issue $issue): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Issue $issue): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Issue $issue): bool
    {
        return $user->isAdmin();
    }

    public function addProgress(User $user, Issue $issue): bool
    {
        return $user->is_active;
    }

    public function assign(User $user, Issue $issue, ?User $assignee = null): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $assignee?->is($user));
    }
}
