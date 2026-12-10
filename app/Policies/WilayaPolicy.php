<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wilaya;

class WilayaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_wilaya');
    }

    public function view(User $user, Wilaya $wilaya): bool
    {
        return $user->can('view_wilaya');
    }

    public function create(User $user): bool
    {
        return $user->can('create_wilaya');
    }

    public function update(User $user, Wilaya $wilaya): bool
    {
        return $user->can('update_wilaya');
    }

    public function delete(User $user, Wilaya $wilaya): bool
    {
        return $user->can('delete_wilaya');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_wilaya');
    }

    public function restore(User $user, Wilaya $wilaya): bool
    {
        return $user->can('delete_wilaya');
    }

    public function forceDelete(User $user, Wilaya $wilaya): bool
    {
        return $user->can('delete_wilaya');
    }
}
