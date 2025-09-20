<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Receiver;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReceiverPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_receivers::receiver');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Receiver $receiver): bool
    {
        return $user->can('view_receivers::receiver');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_receivers::receiver');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Receiver $receiver): bool
    {
        return $user->can('update_receivers::receiver');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Receiver $receiver): bool
    {
        return $user->can('delete_receivers::receiver');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_receivers::receiver');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Receiver $receiver): bool
    {
        return $user->can('force_delete_receivers::receiver');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_receivers::receiver');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Receiver $receiver): bool
    {
        return $user->can('restore_receivers::receiver');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_receivers::receiver');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Receiver $receiver): bool
    {
        return $user->can('replicate_receivers::receiver');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_receivers::receiver');
    }
}
