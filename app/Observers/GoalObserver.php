<?php

namespace App\Observers;

use App\Models\Goal;

class GoalObserver
{
    /**
     * Handle the Goal "created" event.
     */
    public function created(Goal $goal): void
    {
        // Set default status if not provided
        if (!$goal->status) {
            $goal->status = 'active';
        }
    }

    /**
     * Handle the Goal "updated" event.
     */
    public function updated(Goal $goal): void
    {
        // Auto-complete goal if all tasks are completed
        if ($goal->tasks()->exists()) {
            $totalTasks = $goal->tasks()->count();
            $completedTasks = $goal->tasks()->where('completed', true)->count();

            if ($totalTasks > 0 && $totalTasks === $completedTasks && $goal->status !== 'completed') {
                $goal->status = 'completed';
                $goal->saveQuietly();
            }
        }
    }
}
