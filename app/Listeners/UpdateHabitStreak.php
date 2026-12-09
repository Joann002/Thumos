<?php

namespace App\Listeners;

use App\Events\HabitCompleted;
use App\Services\StreakCalculator;

class UpdateHabitStreak
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private StreakCalculator $streakCalculator
    ) {}

    /**
     * Handle the event.
     */
    public function handle(HabitCompleted $event): void
    {
        $habit = $event->habitLog->habit;

        // Recalculate streaks
        $streaks = $this->streakCalculator->calculateStreaks($habit);

        $habit->update([
            'current_streak' => $streaks['current'],
            'longest_streak' => max($habit->longest_streak, $streaks['longest']),
            'total_completions' => $habit->total_completions + 1,
        ]);
    }
}
