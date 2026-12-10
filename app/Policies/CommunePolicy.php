<?php

namespace App\Policies;

use App\Models\Commune;
use App\Models\User;

class CommunePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_commune');
    }

    public function view(User $user, Commune $commune): bool
    {
        return $user->can('view_commune');
    }

    public function create(User $user): bool
    {
        return $user->can('create_commune');
    }

    public function update(User $user, Commune $commune): bool
    {
        return $user->can('update_commune');
    }

    public function delete(User $user, Commune $commune): bool
    {
        return $user->can('delete_commune');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_commune');
    }

    public function restore(User $user, Commune $commune): bool
    {
        return $user->can('delete_commune');
    }

    public function forceDelete(User $user, Commune $commune): bool
    {
        return $user->can('delete_commune');
    }
}
