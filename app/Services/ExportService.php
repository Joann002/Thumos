<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class ExportService
{
    /**
     * Export user data to JSON
     */
    public function exportUserData(User $user): array
    {
        return [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at->toIso8601String(),
            ],
            'goals' => $user->goals()->with('tasks')->get()->map(function ($goal) {
                return [
                    'title' => $goal->title,
                    'description' => $goal->description,
                    'status' => $goal->status,
                    'target_date' => $goal->target_date?->format('Y-m-d'),
                    'tasks' => $goal->tasks->map(fn($task) => [
                        'title' => $task->title,
                        'completed' => $task->completed,
                    ]),
                ];
            }),
            'habits' => $user->habits()->get()->map(function ($habit) {
                return [
                    'name' => $habit->name,
                    'description' => $habit->description,
                    'frequency' => $habit->frequency,
                    'current_streak' => $habit->current_streak,
                    'longest_streak' => $habit->longest_streak,
                ];
            }),
            'journal_entries' => $user->journalEntries()->get()->map(function ($entry) {
                return [
                    'date' => $entry->date->format('Y-m-d'),
                    'content' => $entry->content,
                    'mood' => $entry->mood,
                ];
            }),
            'exported_at' => Carbon::now()->toIso8601String(),
        ];
    }
}
