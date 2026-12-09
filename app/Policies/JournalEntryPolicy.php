<?php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;

class JournalEntryPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, JournalEntry $entry): bool
    {
        return $entry->user_id === $user->id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, JournalEntry $entry): bool
    {
        return $entry->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, JournalEntry $entry): bool
    {
        return $entry->user_id === $user->id;
    }
}
