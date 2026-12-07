<?php

namespace App\Policies;

use App\Models\User;

class HandoverPolicy
{
    public function viewAny(User $user): bool { return $user->is_active; }
    public function view(User $user): bool { return $user->is_active; }
    public function create(User $user): bool { return $user->is_active; }
}
