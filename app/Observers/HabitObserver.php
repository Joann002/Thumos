<?php

namespace App\Observers;

use App\Models\Habit;

class HabitObserver
{
    /**
     * Handle the Habit "created" event.
     */
    public function created(Habit $habit): void
    {
        // Initialize streak values
        if ($habit->current_streak === null) {
            $habit->current_streak = 0;
        }
        if ($habit->longest_streak === null) {
            $habit->longest_streak = 0;
        }
        if ($habit->total_completions === null) {
            $habit->total_completions = 0;
        }
    }

    /**
     * Handle the Habit "updated" event.
     */
    public function updated(Habit $habit): void
    {
        // Update longest streak if current streak exceeds it
        if ($habit->current_streak > $habit->longest_streak) {
            $habit->longest_streak = $habit->current_streak;
        }
    }
}
