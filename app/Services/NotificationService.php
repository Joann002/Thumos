<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\DailyHabitReminder;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Send habit reminders to all users
     */
    public function sendHabitReminders(): int
    {
        $users = User::whereHas('habits', function ($query) {
            $query->where('is_active', true)
                  ->whereNotNull('reminder_time');
        })->get();

        $count = 0;

        foreach ($users as $user) {
            $habits = $user->habits()
                ->where('is_active', true)
                ->whereNotNull('reminder_time')
                ->get();

            if ($habits->isNotEmpty()) {
                $user->notify(new DailyHabitReminder($habits));
                $count++;
            }
        }

        return $count;
    }

    /**
     * Send custom notification to user
     */
    public function sendCustomNotification(User $user, string $title, string $message): void
    {
        // Implementation for custom notifications
        Notification::send($user, new \App\Notifications\CustomNotification($title, $message));
    }

    /**
     * Schedule notification for later
     */
    public function scheduleNotification(User $user, string $type, \DateTime $scheduledFor): void
    {
        // Store scheduled notification in database
        // Will be processed by a job
    }
}
