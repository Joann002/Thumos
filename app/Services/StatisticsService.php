<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class StatisticsService
{
    /**
     * Get user statistics for a date range
     */
    public function getUserStatistics(User $user, Carbon $startDate, Carbon $endDate): array
    {
        return [
            'habits' => $this->getHabitStatistics($user, $startDate, $endDate),
            'goals' => $this->getGoalStatistics($user, $startDate, $endDate),
            'journal' => $this->getJournalStatistics($user, $startDate, $endDate),
        ];
    }

    /**
     * Get habit-related statistics
     */
    private function getHabitStatistics(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $habits = $user->habits;
        $totalCompletions = $user->habitLogs()
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->count();

        return [
            'total_habits' => $habits->count(),
            'active_habits' => $habits->count(),
            'total_completions' => $totalCompletions,
            'average_streak' => $habits->avg('current_streak') ?? 0,
        ];
    }

    /**
     * Get goal-related statistics
     */
    private function getGoalStatistics(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $goals = $user->goals;

        return [
            'total_goals' => $goals->count(),
            'active_goals' => $goals->where('status', 'active')->count(),
            'completed_goals' => $goals->where('status', 'completed')->count(),
            'completion_rate' => $goals->count() > 0 
                ? ($goals->where('status', 'completed')->count() / $goals->count()) * 100
                : 0,
        ];
    }

    /**
     * Get journal-related statistics
     */
    private function getJournalStatistics(User $user, Carbon $startDate, Carbon $endDate): array
    {
        $entries = $user->journalEntries()
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        return [
            'total_entries' => $entries->count(),
            'entries_this_period' => $entries->count(),
            'average_mood' => $this->calculateAverageMoodScore($entries),
        ];
    }

    /**
     * Calculate average mood score
     */
    private function calculateAverageMoodScore($entries): float
    {
        if ($entries->isEmpty()) {
            return 0;
        }

        $scores = [
            'excellent' => 5,
            'good' => 4,
            'neutral' => 3,
            'bad' => 2,
            'terrible' => 1,
        ];

        $total = $entries->sum(fn($entry) => $scores[$entry->mood] ?? 0);
        return round($total / $entries->count(), 2);
    }
}
