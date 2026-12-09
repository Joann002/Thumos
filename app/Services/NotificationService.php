<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\DailyHabitReminder;
use Illuminate\Support\Carbon;

class NotificationService
{
    /**
     * Send habit reminders to users
     */
    public function sendHabitReminders(): int
    {
        $now = Carbon::now()->format('H:i');
        $count = 0;

        $users = User::whereHas('habits', function ($query) use ($now) {
            $query->where('reminder_time', $now);
        })->with('habits')->get();

        foreach ($users as $user) {
            $habits = $user->habits()
                ->where('reminder_time', $now)
                ->get();

            if ($habits->isNotEmpty()) {
                $user->notify(new DailyHabitReminder($habits));
                $count++;
            }
        }

        return $count;
    }

    /**
     * Check if user has pending reminders
     */
    public function hasPendingReminders(User $user): bool
    {
        return $user->habits()
            ->whereNotNull('reminder_time')
            ->exists();
    }
}
