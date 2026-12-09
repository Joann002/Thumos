<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send habit reminders daily
        $schedule->command('habits:send-reminders')
            ->everyMinute();

        // Generate weekly reports
        $schedule->command('report:generate')
            ->weekly()
            ->sundays()
            ->at('20:00');

        // Clean old logs monthly
        $schedule->command('logs:clean --days=90')
            ->monthly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
