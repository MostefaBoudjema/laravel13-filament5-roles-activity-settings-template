<?php

namespace App\Policies;

use App\Models\Daira;
use App\Models\User;

class DairaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_daira');
    }

    public function view(User $user, Daira $daira): bool
    {
        return $user->can('view_daira');
    }

    public function create(User $user): bool
    {
        return $user->can('create_daira');
    }

    public function update(User $user, Daira $daira): bool
    {
        return $user->can('update_daira');
    }

    public function delete(User $user, Daira $daira): bool
    {
        return $user->can('delete_daira');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_daira');
    }

    public function restore(User $user, Daira $daira): bool
    {
        return $user->can('delete_daira');
    }

    public function forceDelete(User $user, Daira $daira): bool
    {
        return $user->can('delete_daira');
    }
}
