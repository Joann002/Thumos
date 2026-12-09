<?php

namespace App\Services;

use Illuminate\Support\Collection;

class MoodAnalyzer
{
    /**
     * Analyze mood distribution
     */
    public function analyzeMoodDistribution(Collection $entries): array
    {
        $distribution = $entries->groupBy('mood')->map(fn ($group) => $group->count());

        return [
            'excellent' => $distribution->get('excellent', 0),
            'good' => $distribution->get('good', 0),
            'neutral' => $distribution->get('neutral', 0),
            'bad' => $distribution->get('bad', 0),
            'terrible' => $distribution->get('terrible', 0),
        ];
    }

    /**
     * Calculate average mood score
     */
    public function calculateAverageMood(Collection $entries): float
    {
        $moodScores = [
            'excellent' => 5,
            'good' => 4,
            'neutral' => 3,
            'bad' => 2,
            'terrible' => 1,
        ];

        if ($entries->isEmpty()) {
            return 0;
        }

        $totalScore = $entries->sum(function ($entry) use ($moodScores) {
            return $moodScores[$entry->mood] ?? 0;
        });

        return round($totalScore / $entries->count(), 2);
    }

    /**
     * Get mood trend (improving, declining, stable)
     */
    public function getMoodTrend(Collection $entries): string
    {
        if ($entries->count() < 2) {
            return 'insufficient_data';
        }

        $moodScores = [
            'excellent' => 5,
            'good' => 4,
            'neutral' => 3,
            'bad' => 2,
            'terrible' => 1,
        ];

        $recentEntries = $entries->sortByDesc('date')->take(7);
        $olderEntries = $entries->sortByDesc('date')->skip(7)->take(7);

        if ($olderEntries->isEmpty()) {
            return 'insufficient_data';
        }

        $recentAvg = $recentEntries->avg(fn ($e) => $moodScores[$e->mood] ?? 0);
        $olderAvg = $olderEntries->avg(fn ($e) => $moodScores[$e->mood] ?? 0);

        $difference = $recentAvg - $olderAvg;

        if ($difference > 0.3) {
            return 'improving';
        } elseif ($difference < -0.3) {
            return 'declining';
        }

        return 'stable';
    }
}
