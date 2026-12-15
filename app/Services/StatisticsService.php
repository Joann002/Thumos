<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    /**
     * Get user dashboard statistics
     */
    public function getDashboardStats(User $user): array
    {
        return [
            'habits' => $this->getHabitStats($user),
            'goals' => $this->getGoalStats($user),
            'journal' => $this->getJournalStats($user),
            'streaks' => $this->getStreakStats($user),
        ];
    }

    /**
     * Get habit statistics
     */
    protected function getHabitStats(User $user): array
    {
        $habits = $user->habits;

        return [
            'total' => $habits->count(),
            'active' => $habits->where('is_active', true)->count(),
            'completed_today' => $user->habitLogs()
                ->whereDate('logged_at', Carbon::today())
                ->distinct('habit_id')
                ->count(),
            'completion_rate' => $this->calculateHabitCompletionRate($user),
        ];
    }

    /**
     * Get goal statistics
     */
    protected function getGoalStats(User $user): array
    {
        $goals = $user->goals;

        return [
            'total' => $goals->count(),
            'completed' => $goals->where('status', 'completed')->count(),
            'in_progress' => $goals->where('status', 'in_progress')->count(),
            'pending' => $goals->where('status', 'pending')->count(),
            'completion_rate' => $goals->count() > 0 
                ? round(($goals->where('status', 'completed')->count() / $goals->count()) * 100, 2)
                : 0,
        ];
    }

    /**
     * Get journal statistics
     */
    protected function getJournalStats(User $user): array
    {
        return [
            'total_entries' => $user->journalEntries()->count(),
            'this_month' => $user->journalEntries()
                ->whereMonth('entry_date', Carbon::now()->month)
                ->count(),
            'this_week' => $user->journalEntries()
                ->whereBetween('entry_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])
                ->count(),
        ];
    }

    /**
     * Get streak statistics
     */
    protected function getStreakStats(User $user): array
    {
        $habits = $user->habits()->where('is_active', true)->get();
        $streaks = [];

        foreach ($habits as $habit) {
            $streaks[$habit->id] = app(StreakCalculator::class)->calculate($habit);
        }

        return [
            'longest' => !empty($streaks) ? max($streaks) : 0,
            'average' => !empty($streaks) ? round(array_sum($streaks) / count($streaks), 1) : 0,
            'by_habit' => $streaks,
        ];
    }

    /**
     * Calculate habit completion rate for the last 30 days
     */
    protected function calculateHabitCompletionRate(User $user): float
    {
        $days = 30;
        $habits = $user->habits()->where('is_active', true)->count();
        
        if ($habits === 0) return 0;

        $expectedLogs = $habits * $days;
        $actualLogs = $user->habitLogs()
            ->where('logged_at', '>=', Carbon::now()->subDays($days))
            ->count();

        return round(($actualLogs / $expectedLogs) * 100, 2);
    }
}
