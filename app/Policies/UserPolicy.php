<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_user');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->can('view_user') || $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_user');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->can('update_user') || $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Prevent deleting oneself or if user has delete permission
        if ($user->id === $model->id) {
            return false;
        }

        return $user->can('delete_user');
    }

    /**
     * Determine whether the user can impersonate others.
     */
    public function canImpersonate(User $user): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can be impersonated.
     */
    public function canBeImpersonated(User $user): bool
    {
        return !$user->hasRole('super_admin');
    }
}
