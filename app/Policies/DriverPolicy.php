<?php

namespace App\Policies;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DriverPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Default to false - restrict listing unless explicitly allowed
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Driver $driver): bool
    {
        // Owners and admins can view
        return $user->id === $driver->user_id || ($user->is_admin ?? false);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Any authenticated user may create a driver for themselves
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Driver $driver): bool
    {
        // Owners and admins can update
        return $user->id === $driver->user_id || ($user->is_admin ?? false);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Driver $driver): bool
    {
        // Allow deletion for owner or admin
        return $user->id === $driver->user_id || ($user->is_admin ?? false);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Driver $driver): bool
    {
        // Allow restore for owner or admin
        return $user->id === $driver->user_id || ($user->is_admin ?? false);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Driver $driver): bool
    {
        // Force delete should be limited to admins only
        return ($user->is_admin ?? false);
    }
}
